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
        Schema::create('purchase_sale_logs', function (Blueprint $table) {
            $table->id();

            #Таблица покупок
            $table->date('purchases_date');
            $table->string('purchases_document_num')->nullable();
            $table->string('loading_point')->nullable();
            $table->string('supplier')->nullable();
            $table->string('culture')->nullable();
            $table->integer('purchases_quantity')->nullable();
            $table->decimal('purchases_price', 12, 2)->nullable();
            $table->decimal('purchases_summ', 14, 2)->nullable();

            #Таблица продаж
            $table->date('sales_date')->nullable();
            $table->string('sales_document_num')->nullable();
            $table->string('unloading_point')->nullable();
            $table->string('customer')->nullable();
            $table->integer('sales_quantity')->nullable();
            $table->decimal('sales_price', 12, 2)->nullable();
            $table->decimal('sales_summ', 14, 2)->nullable();
            
            #Таблица транспорт
            $table->integer('weight')->nullable();
            $table->string('transport_document_num')->nullable();
            $table->string('carier')->nullable();
            $table->string('auto_num')->nullable();
            $table->decimal('rate', 12, 2)->nullable();
            $table->decimal('t_km', 14, 2)->nullable();
            $table->decimal('transport_summ', 14, 2)->nullable();

            #Финасовый итог
            $table->decimal('total_summ', 14, 2)->nullable();

            #Примечание
            $table->string('note')->nullable();

            #Банк
            $table->date('bank_data')->nullable();
            $table->decimal('incomes', 14, 2)->nullable();
            $table->decimal('expences', 14, 2)->nullable();
            $table->decimal('result', 14, 2)->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('purchase_sale_logs');
    }
};
