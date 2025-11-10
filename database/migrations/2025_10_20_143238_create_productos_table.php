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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_id_vendedor')->references('id')->on('vendedor');
            $table->foreignId('fk_id_tipo_producto')->references('id')->on('tipo_producto');
            $table->enum('estado',['activo','bloqueado']);
            $table->string('nombre_producto');
            $table->text('descripcion');
            $table->string('imagen')->nullable();
            $table->integer('stock');
            $table->decimal('precio',15,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
