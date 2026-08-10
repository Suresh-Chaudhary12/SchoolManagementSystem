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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
              $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
             $table->string('city')->nullable();
    $table->string('district')->nullable();
    $table->string('province')->nullable();
    $table->string('country')->default('Nepal');
            $table->string('logo')->nullable();
              $table->string('website')->nullable();
    $table->string('principal_name')->nullable();
    $table->date('established_at')->nullable();
    $table->text('description')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
