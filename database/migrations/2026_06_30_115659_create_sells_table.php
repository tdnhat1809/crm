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
        Schema::create('sells', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->cascadeOnUpdate();
            $table->unsignedTinyInteger('status')->default('0')->comment("0: chưa bán, 1: đã bán xong, 2: lưu kho");
            
            $table->string('name')->nullable();
            $table->integer('shipment_revenue')->nullable();
            $table->integer('profit')->nullable();
            $table->unsignedTinyInteger('storage')->default('0')->comment("0: không, 1: có");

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
        Schema::dropIfExists('sells');
    }
};
