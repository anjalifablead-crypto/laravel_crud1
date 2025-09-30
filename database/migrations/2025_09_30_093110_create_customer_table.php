<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer', function (Blueprint $table) {
            $table->bigIncrements('cid');
            $table->string('cname');
            $table->string('age');
            $table->string('mail');
            $table->string('gender');
            $table->string('hobby')->nullable();
            $table->string('city');
            $table->string('image')->nullable();
            $table->string('pass');
            $table->string('rpass');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
