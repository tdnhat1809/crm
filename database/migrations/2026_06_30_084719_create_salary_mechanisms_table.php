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
        Schema::create('salary_mechanisms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate();
            $table->integer('salary')->default('0')->nullable();
            $table->integer('ot_day')->default('0')->nullable();
            $table->integer('ot_hours')->default('0')->nullable();
            $table->integer('responsibility')->default('0')->nullable();
            $table->integer('enthusiasm')->default('0')->nullable();
            $table->integer('support')->default('0')->nullable();
            $table->integer('salary_keep')->default('0')->nullable();
            $table->integer('salary_need_keep')->default('0')->nullable();
            $table->integer('month_keep')->default('0')->nullable();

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
        Schema::dropIfExists('salary_mechanisms');
    }
};
