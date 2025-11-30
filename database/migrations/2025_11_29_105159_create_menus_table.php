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
        Schema::create('menus', function (Blueprint $table) {
           $table->id('id_menu'); // gunakan id_menu sebagai primary key
            $table->string('name'); // nama menu
            $table->text('description')->nullable(); // deskripsi menu
            $table->string('category'); // kategori menu
            $table->decimal('price', 12, 2); // harga
            $table->enum('status', ['tersedia', 'habis'])->default('tersedia'); // status stock
            $table->string('image')->nullable(); // nama file gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
