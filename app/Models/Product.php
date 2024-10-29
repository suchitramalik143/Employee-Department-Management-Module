<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    public $timestamps = true;
    protected $fillable = array('name', 'sku', 'slug', 'product_code', 'description', 'meta_title', 'short_description', 'meta_description', 'keywords', 'stock_quantity', 'min_order_quantity',
    'price', 'is_artwork', 'discount_type', 'discount_value', 'is_featured', 'display_price',
    'zoho_item_id', 'is_gift_hamper', 'gst_type', 'gst_percentage', 'is_customizable', 'additional_shipping_charges',
    'faqs', 'is_special', 'price_type', 'status', 'image');

}
