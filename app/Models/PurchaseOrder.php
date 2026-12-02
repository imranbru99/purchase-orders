<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = ['number', 'supplier', 'total', 'arrived'];

    protected $casts = ['total' => 'decimal:2', 'arrived' => 'boolean'];
}
