<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingItems extends Model
{
    use HasFactory;
    protected $table = 'billing_items';
    protected $guarded = [];
    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
    public function products()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
