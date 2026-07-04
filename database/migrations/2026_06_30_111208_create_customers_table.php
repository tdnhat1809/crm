<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('fullname')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('source')->nullable();
            $table->unsignedTinyInteger('classify')->default('0')->comment("0: hết hàng, 1: còn hàng");
            $table->string('product_sale')->nullable();
            $table->unsignedTinyInteger('scale')->default('0')->comment("0: nhỏ, 1: vừa, 2: lớn");
            $table->foreignId('care_customer_id')->nullable()->constrained('users')->cascadeOnUpdate();
            $table->text('information')->nullable();
            $table->unsignedTinyInteger('potential')->default('0')->comment("0: nhỏ, 1: vừa, 2: lớn");
            $table->text('note')->nullable();
            
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
