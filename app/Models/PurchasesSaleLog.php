<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasesSaleLog extends Model
{
    protected $table = 'purchase_sale_logs';

    protected $fillable = [
        //  ПОКУПКИ
        'purchases_date',
        'purchases_document_num',
        'loading_point',
        'supplier',
        'culture',
        'purchases_quantity',
        'purchases_price',
        'purchases_summ',

        //  ПРОДАЖИ
        'sales_date',
        'sales_document_num',
        'unloading_point',
        'customer',
        'sales_quantity',
        'sales_price',
        'sales_summ',

        //  ТРАНСПОРТ
        'weight',
        'transport_document_num',
        'carier',
        'auto_num',
        'rate',
        't_km',
        'transport_summ',

        //  ФИНАНСЫ
        'total_summ',

        //  ПРИМЕЧАНИЕ
        'note',

        //  БАНК
        'bank_data',
        'incomes',
        'expences',
        'result',
    ];
}
