<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;
    //
    protected $fillable = [
    'name',
    'generic_name',
    'category_id',
    'batch_no',
    'expiry',
    'stock',
    'selling_price',
    'stock_status',
    ];

    public function categories(){
     return $this->belongsTo(Category::class);
    }
}
