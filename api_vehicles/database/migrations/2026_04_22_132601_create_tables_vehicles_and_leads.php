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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->enum('type',['car', 'motorcycle']);
            $table->string('brand')->default('Honda');
            $table->string('model');
            $table->integer('year');
            $table->decimal('price', 10, 2);
            $table->string('color');
            $table->integer('mileage');
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', '100');
            $table->string('email', '100');
            $table->string('phone', '20');
            $table->text('message')->nullable();
            $table->foreignId('id_vehicles')->constrained('vehicles');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('leads');
        Schema::enableForeignKeyConstraints();
    }
};
