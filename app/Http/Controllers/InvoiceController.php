<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    // Display all invoices
    public function index(Request $request)
    {
        $invoices = $this->invoiceService->getInvoices(auth()->user(), $request->search);

        if ($request->ajax()) {
            return view('invoices.partials.table', compact('invoices'))->render();
        }

        return view('invoices.index', compact('invoices'));
    }

    // Show form to create invoice
    public function create()
    {
        $clients = auth()->user()->isAdmin()
            ? Client::all()
            : Client::where('user_id', auth()->id())->get();

        return view('invoices.create', compact('clients'));
    }

    // Store new invoice
    public function store(InvoiceRequest $request)
    {
        $invoice = $this->invoiceService->createInvoice(auth()->user(), $request->validated());

        return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    // Show invoice
    public function show(Invoice $invoice)
    {
        $this->invoiceService->authorizeInvoice(auth()->user(), $invoice);

        return view('invoices.show', compact('invoice'));
    }

    // Show edit form
    public function edit(Invoice $invoice)
    {
        $this->invoiceService->authorizeInvoice(auth()->user(), $invoice);

        $clients = auth()->user()->isAdmin()
            ? Client::all()
            : Client::where('user_id', auth()->id())->get();

        $invoice->load('items');

        return view('invoices.edit', compact('invoice', 'clients'));
    }

    // Update invoice
    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        $this->invoiceService->authorizeInvoice(auth()->user(), $invoice);
        $this->invoiceService->updateInvoice($invoice, $request->validated());

        return redirect()->route('invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح');
    }

    // Delete invoice
    public function destroy(Invoice $invoice)
    {
        $this->invoiceService->authorizeInvoice(auth()->user(), $invoice);
        $this->invoiceService->deleteInvoice($invoice);

        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }

    // Download PDF
    public function downloadPdf(Invoice $invoice)
    {
        $this->invoiceService->authorizeInvoice(auth()->user(), $invoice);

        return $this->invoiceService->downloadPdf($invoice);
    }
}
