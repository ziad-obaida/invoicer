<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class InvoiceService
{
    // Get invoices with optional search
    public function getInvoices($user, $search = null)
    {
        $query = $user->isAdmin()
            ? Invoice::with('client')->latest()
            : Invoice::with('client')->where('user_id', $user->id)->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhere('invoice_number', 'like', "%{$search}%");
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    // Create invoice
    public function createInvoice($user, array $data): Invoice
    {
        $invoiceNumber = 'INV-'.strtoupper(Str::random(8));

        $totalAmount = 0;
        foreach ($data['items'] as $item) {
            $totalAmount += $item['quantity'] * $item['price'];
        }

        $invoice = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $data['client_id'],
            'invoice_number' => $invoiceNumber,
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'],
            'total_amount' => $totalAmount,
        ]);

        foreach ($data['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['quantity'] * $item['price'],
            ]);
        }

        return $invoice;
    }

    // Update invoice
    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        $totalAmount = 0;
        foreach ($data['items'] as $item) {
            $totalAmount += $item['quantity'] * $item['price'];
        }

        $invoice->update([
            'client_id' => $data['client_id'],
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'],
            'total_amount' => $totalAmount,
        ]);

        $invoice->items()->delete();

        foreach ($data['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['quantity'] * $item['price'],
            ]);
        }

        return $invoice;
    }

    // Delete invoice
    public function deleteInvoice(Invoice $invoice): void
    {
        $invoice->delete();
    }

    // Download PDF
    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load('items', 'client');
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

        return $pdf->download('Invoice-'.$invoice->invoice_number.'.pdf');
    }

    // Authorization check
    public function authorizeInvoice($user, Invoice $invoice)
    {
        if ($user->isUser() && $invoice->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }
    }
}
