<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchasesSaleLog;

class PurchaseSaleLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_table = PurchasesSaleLog::all();
        return view('workspace.index', ['data_table' => $data_table]);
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
        $request->validate([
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
        ]);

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
