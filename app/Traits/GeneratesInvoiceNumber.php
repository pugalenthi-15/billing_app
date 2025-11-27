<?php

namespace App\Traits;

use App\Models\Bill;
use Illuminate\Support\Facades\DB;

trait GeneratesInvoiceNumber
{
    public function generateInvoiceNumber()
    {
        $latest = Bill::latest('id')->first();
        $nextNumber = $latest ? $latest->id + 1 : 1;
        return 'INV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
