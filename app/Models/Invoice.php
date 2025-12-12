<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'total_amount',
    ];

    // Invoice belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Invoice belongs to a client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Invoice has many items
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
