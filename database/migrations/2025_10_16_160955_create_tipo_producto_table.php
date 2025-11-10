<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipo_producto', function (Blueprint $table) {
            $table->id();
            $table->string('categoria');
            $table->timestamps();
        });
         DB::unprepared('
    INSERT INTO tipo_producto (categoria) VALUES
    ("Computadores portátiles"),
    ("Computadores de escritorio"),
    ("Monitores"),
    ("Teclados y mouse"),
    ("Audífonos y micrófonos"),
    ("Tarjetas gráficas"),
    ("Memorias RAM"),
    ("Accesorios para laptop"),
    ("Discos duros y SSD");
');
    }
    public function down(): void
    {
        Schema::dropIfExists('tipo_producto');
    }
};
