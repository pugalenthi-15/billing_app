<?php

namespace App\Models;

use App\Traits\GeneratesInvoiceNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $table = 'bill';
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function billing_items()
    {
        return $this->hasMany(BillingItems::class);
    }

}
