<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProductsTable extends Migration
{

    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 500);
            $table->string('slug', 500);
            $table->string('product_code', 250)->nullable();
            $table->string('sku', 100)->nullable();
            $table->mediumText('description')->nullable();
            $table->string('short_description', 100)->nullable();
            $table->string('meta_title', 255)->nullable();
            $table->string('meta_description', 255)->nullable();
            $table->string('keywords', 200)->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->integer('min_order_quantity')->default(1);
            $table->decimal('price', 10, 2)->default(0)->nullable();
            $table->string('image', 200)->nullable();
            $table->enum('discount_type', array('percent', 'fixed'))->nullable();
            $table->decimal('discount_value', 10, 2)->nullable();
            $table->decimal('display_price', 10, 2)->nullable();
            $table->string('zoho_item_id', 100)->nullable();
            $table->decimal('gst_percentage', 10, 2)->nullable();
            $table->mediumText('faqs')->nullable();
            $table->enum('price_type', ['configured_price', 'simple_price'])->default('simple_price');
            $table->decimal('additional_shipping_charges', 10, 2)->nullable();
            $table->boolean('status')->default(true);
            $table->boolean('is_special')->default(false);
            $table->boolean('is_customizable')->default(false);
            $table->boolean('is_artwork')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_gift_hamper')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::drop('products');
    }
}
