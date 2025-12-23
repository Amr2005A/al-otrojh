<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
protected $fillable = [
    'title',          // مهم جدًا
    'total_amount',   // مهم جدًا
    'invoice_number',
];


    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
