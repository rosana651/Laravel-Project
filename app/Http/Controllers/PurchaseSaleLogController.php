<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchasesSaleLog;

class PurchaseSaleLogController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchasesSaleLog::query();
        
        $columnLabels = [
            'purchases_date' => 'ДАТА ПОКУПКИ',
            'purchases_document_num' => '№ ДОК',
            'loading_point' => 'ПУНКТ ПОГРУЗКИ',
            'supplier' => 'ПОСТАВЩИК',
            'culture' => 'КУЛЬТУРА',
            'purchases_quantity' => 'КОЛ-ВО',
            'purchases_price' => 'ЦЕНА',
            'purchases_summ' => 'СУММА',

            'sales_date' => 'ДАТА ПРОДАЖИ',
            'sales_document_num' => '№ ДОК',
            'unloading_point' => 'ПУНКТ ВЫГРУЗКИ',
            'customer' => 'ПОКУПАТЕЛЬ',
            'sales_quantity' => 'КОЛ-ВО',
            'sales_price' => 'ЦЕНА',
            'sales_summ' => 'СУММА',

            'weight' => 'ВЕС +/-',
            'transport_document_num' => '№ ДОК',
            'carier' => 'ПЕРЕВОЗЧИК',
            'auto_num' => '№ АВТО',
            'rate' => 'ТАРИФ',
            't_km' => 'Т/КМ',
            'total_summ' => 'СУММА',

            'result' => 'ФИНАНС ИТОГ',
            'note' => 'ПРИМЕЧАНИЕ',
            'bank_data' => 'ДАТА',
            'incomes' => 'ПРИХОД',
            'expences' => 'РАСХОД',
            'total_summ' => 'ИТОГ',
        ];

        $rangeFields = [
            'purchases_date',
            'purchases_quantity',
            'purchases_price',
            'purchases_summ',
            'sales_date',
            'sales_quantity',
            'sales_price',
            'sales_summ',
            'weight',
            'rate',
            't_km',
            'total_summ',
            'bank_data',
            'incomes',
            'expences',
            'result',
        ];
        
        $likeFields = [
            'purchases_document_num',
            'loading_point',
            'supplier',
            'culture',
            'sales_document_num',
            'unloading_point',
            'customer',
            'transport_document_num',
            'carier',
            'auto_num',
            'note',
        ];

        foreach ($likeFields as $field) {
            $query->when($request->filled($field), function ($q) use ($request, $field) {
                $q->where($field, 'like', '%' . $request->$field . '%');
            });
        }


        foreach ($rangeFields as $field) {
            $query->when($request->filled($field . '_from'), function ($q) use ($request, $field) {
                $q->where($field, '>=', $request->{$field . '_from'});
            });

            $query->when($request->filled($field . '_to'), function ($q) use ($request, $field) {
                $q->where($field, '<=', $request->{$field . '_to'});
            });
        }

        #Выбор колонок
        $allowedColumns = array_merge($likeFields, $rangeFields);
        $columns = array_intersect(
            $request->input('columns', []),
            $allowedColumns
        );

        if (!empty($columns)) {
            $query->select($columns);
        }
        

        $data_table = $query->get();

        return view('workspace.index', ['data_table' => $data_table, 'columns' => $columns,'columnLabels' => $columnLabels]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        #Покупки
        'purchases_date' => ['required', 'date', 'before_or_equal:today'],
        'purchases_document_num' => ['nullable', 'string', 'max:50'],
        'loading_point' => ['nullable', 'string', 'max:255'],
        'supplier' => ['nullable', 'string', 'max:255'],
        'culture' => ['nullable', 'string', 'max:255'],
        'purchases_quantity' => ['nullable', 'integer', 'min:0'],
        'purchases_price' => ['nullable', 'numeric', 'min:0'],
        'purchases_summ' => ['nullable', 'numeric'],

        #Продажи
        'sales_date' => ['nullable', 'date', 'before_or_equal:today'],
        'sales_document_num' => ['nullable', 'string', 'max:50'],
        'unloading_point' => ['nullable', 'string', 'max:255'],
        'customer' => ['nullable', 'string', 'max:255'],
        'sales_quantity' => ['nullable', 'integer', 'min:0'],
        'sales_price' => ['nullable', 'numeric', 'min:0'],
        'sales_summ' => ['nullable', 'numeric'],

        #Транспорт
        'weight' => ['nullable', 'integer', 'min:0'],
        'transport_document_num' => ['nullable', 'string', 'max:50'],
        'carier' => ['nullable', 'string', 'max:255'],
        'auto_num' => ['nullable', 'string', 'max:20'],
        'rate' => ['nullable', 'numeric', 'min:0'],
        't_km' => ['nullable', 'numeric', 'min:0'],
        'transport_summ' => ['nullable', 'numeric'],

        #Финансовый итог
        'total_summ' => ['nullable', 'numeric'],

        #Примечание
        'note' => ['nullable', 'string', 'max:255'],

        #Банк
        'bank_data' => ['nullable', 'date', 'before_or_equal:today'],
        'incomes' => ['nullable', 'numeric'],
        'expences' => ['nullable', 'numeric'],
        'result' => ['nullable', 'numeric'],
    ],
    [
    'purchases_date.required' => 'Поле дата обязательно для заполнения',
    'purchases_date.date' => 'Введите корректную дату',
    'purchases_date.before_or_equal' => 'Дата покупки не может быть позже сегодняшнего дня',

    'purchases_quantity.integer' => 'Количество покупки должно быть целым числом',
    'purchases_quantity.min' => 'Количество покупки не может быть отрицательным',

    'purchases_price.numeric' => 'Цена покупки должна быть числом',
    'purchases_price.min' => 'Цена покупки не может быть отрицательной',

    'purchases_summ.numeric' => 'Сумма покупки должна быть числом',

    'sales_date.date' => 'Введите корректную дату продажи',
    'sales_date.before_or_equal' => 'Дата продажи не может быть позже сегодняшнего дня',

    'sales_quantity.integer' => 'Количество продажи должно быть целым числом',
    'sales_quantity.min' => 'Количество продажи не может быть отрицательным',

    'sales_price.numeric' => 'Цена продажи должна быть числом',
    'sales_price.min' => 'Цена продажи не может быть отрицательной',

    'sales_summ.numeric' => 'Сумма продажи должна быть числом',

    'weight.integer' => 'Вес должен быть целым числом',
    'weight.min' => 'Вес не может быть отрицательным',

    'rate.numeric' => 'Ставка должна быть числом',
    'rate.min' => 'Ставка не может быть отрицательной',

    't_km.numeric' => 'Тоннаж или километраж должен быть числом',
    't_km.min' => 'Значение т/км не может быть отрицательным',

    'transport_summ.numeric' => 'Сумма транспорта должна быть числом',

    'total_summ.numeric' => 'Итоговая сумма должна быть числом',

    'bank_data.date' => 'Введите корректную банковскую дату',
    'bank_data.before_or_equal' => 'Банковская дата не может быть позже сегодняшнего дня',

    'incomes.numeric' => 'Доход должен быть числом',
    'expences.numeric' => 'Расход должен быть числом',
    'result.numeric' => 'Результат должен быть числом',
]
);
        PurchasesSaleLog::create([
            #Покупки
            'purchases_date' => $request->purchases_date,
            'purchases_document_num' => $request->purchases_document_num,
            'loading_point' => $request->loading_point,
            'supplier' => $request->supplier,
            'culture' => $request->culture,
            'purchases_quantity' => $request->purchases_quantity,
            'purchases_price' => $request->purchases_price,
            'purchases_summ' => $request->purchases_quantity * $request->purchases_price,
            #Продажи
            'sales_date' => $request->sales_date,
            'sales_document_num' => $request->sales_document_num,
            'unloading_point' => $request->unloading_point,
            'customer' => $request->customer,
            'sales_quantity' => $request->sales_quantity,
            'sales_price' => $request->sales_price,
            'sales_summ' => $request->sales_quantity * $request->sales_price,
            #Транспорт
            'weight' => $request->sales_quantity - $request->purchases_quantity,
            'transport_document_num' => $request->transport_document_num,
            'carier' => $request->carier,
            'auto_num' => $request->auto_num,
            'rate' => $request->rate,
            't_km' => $request->t_km,
            'transport_summ' => $request->rate * $request->t_km,
            #Финансовый итог
            'total_summ' => ($request->sales_quantity * $request->sales_price) - ($request->purchases_quantity * $request->purchases_price) - ($request->rate * $request->t_km),
            #Примечание
            'note' => $request->note,
            #Банк
            'bank_data' => $request->bank_data,
            'incomes' => $request->incomes,
            'expences' => $request->expences,
            'result' => $request->incomes - $request->expences,
        ]);
         return redirect()->route('workspace.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
