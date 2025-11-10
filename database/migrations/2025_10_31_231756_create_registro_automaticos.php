<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('
        CREATE TRIGGER registro_movimiento
        AFTER INSERT ON ventas
        FOR EACH ROW
        BEGIN
            INSERT INTO movimientos (fk_id_producto,tipo_movimientos,cantidad,dinero_venta,descripcion,created_at,updated_at)
            SELECT
                e.fk_id_producto,"Salida",e.cantidad,e.subtotal,"Venta Realizada Con Exit",NOW(),NOW()
            FROM detalle_venta e
            WHERE d.estado = "pagado";
        END
        ');
        DB::unprepared('
        CREATE TRIGGER stock_modificado
        AFTER UPDATE ON detalle_venta
        FOR EACH ROW
        BEGIN
            IF NEW.estado = "pagado" THEN
                UPDATE productos
                SET stock = stock - NEW.cantidad
                WHERE id = NEW.fk_id_producto;
            END IF;
        END
        ');

        DB::unprepared('
        CREATE TRIGGER entradas_stock
        AFTER INSERT ON productos
        FOR EACH ROW
        BEGIN
            INSERT INTO movimientos (
                fk_id_producto,
                tipo_movimientos,
                cantidad,
                dinero_venta,
                descripcion,
                created_at,
                updated_at
            )
            VALUES (
                NEW.id,
                "Entrada",
                NEW.stock,
                0,
                "Movimiento realizado por ingreso de producto al inventario",
                NOW(),
                NOW()
            );
        END
        ');
        DB::unprepared('
        CREATE TRIGGER informes
        AFTER UPDATE ON productos
        FOR EACH ROW
        BEGIN
            IF NEW.stock > OLD.stock THEN
                INSERT INTO movimientos (
                    fk_id_producto,
                    tipo_movimientos,
                    cantidad,
                    dinero_venta,
                    descripcion,
                    created_at,
                    updated_at
                )
                VALUES (
                    NEW.id,
                    "Entrada",
                    NEW.stock - OLD.stock,
                    0,
                    "Movimiento realizado por actualización de inventario",
                    NOW(),
                    NOW()
                );
            END IF;
        END
        ');
         DB::unprepared('
        CREATE TRIGGER actualizaciones
        AFTER INSERT ON VENTAS
        FOR EACH ROW
        BEGIN
            UPDATE detalle_venta
            SET estado = "pagado"
            WHERE id = NEW.fk_detalle_venta;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS registro_movimiento');
        DB::unprepared('DROP TRIGGER IF EXISTS stock_modificado');
        DB::unprepared('DROP TRIGGER IF EXISTS informes');
        DB::unprepared('DROP TRIGGER IF EXISTS entradas_stock');
        DB::unprepared('DROP TRIGGER IF EXISTS actualizaciones');

    }
};
