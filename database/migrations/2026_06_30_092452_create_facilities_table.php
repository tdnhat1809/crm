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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('number')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->nullable();
            $table->string('position')->nullable();
            $table->foreignId('need_user_id')->nullable()->constrained('users')->cascadeOnUpdate();
            $table->foreignId('manager_user_id')->nullable()->constrained('users')->cascadeOnUpdate();
            $table->dateTime('day')->nullable();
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
        Schema::dropIfExists('facilities');
    }
};
