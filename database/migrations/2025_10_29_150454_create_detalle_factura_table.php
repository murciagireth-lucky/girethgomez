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
        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_id_cliente')->references('id')->on('cliente');
            $table->foreignId('fk_id_producto')->references('id')->on('productos');
            $table->integer('cantidad');
            $table->enum("estado",["pendiente","pagado"]);
            $table->double('subtotal',15,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_venta');
    }
};
