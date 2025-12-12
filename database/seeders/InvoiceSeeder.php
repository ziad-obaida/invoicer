<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();

        foreach ($clients as $client) {
            $invoiceCount = rand(1, 5);
            for ($i = 0; $i < $invoiceCount; $i++) {
                $invoiceNumber = 'INV-'.strtoupper(Str::random(8));
                $invoiceDate = now()->subDays(rand(0, 30));
                $dueDate = $invoiceDate->copy()->addDays(15);

                $invoice = Invoice::create([
                    'user_id' => $client->user_id,
                    'client_id' => $client->id,
                    'invoice_number' => $invoiceNumber,
                    'invoice_date' => $invoiceDate,
                    'due_date' => $dueDate,
                    'total_amount' => 0, // سيتم حسابه بعد إضافة العناصر
                ]);

                $totalAmount = 0;
                $itemsCount = rand(1, 5);
                for ($j = 0; $j < $itemsCount; $j++) {
                    $qty = rand(1, 10);
                    $price = rand(50, 500);
                    $total = $qty * $price;
                    $totalAmount += $total;

                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'description' => 'Sample Item '.($j + 1),
                        'quantity' => $qty,
                        'price' => $price,
                        'total' => $total,
                    ]);
                }

                $invoice->update(['total_amount' => $totalAmount]);
            }
        }
    }
}
