@extends('layouts.app')
@section('title', 'Таблица')
    {{-- @php
         dd($data_table);
    @endphp --}}
 @php
    $table_names = ['ДАТА ПОКУПКИ', '№ ДОК', 'ПУНКТ ПОГРУЗКИ', 'ПОСТАВЩИК', 'КУЛЬТУРА','КОЛ-ВО','ЦЕНА','СУММА', #Покупки
                    'ДАТА ПРОДАЖИ', '№ ДОК', 'ПУНКТ ВЫГРУЗКИ', 'ПОКУПАТЕЛЬ', 'КОЛ-ВО','ЦЕНА','СУММА', #Продажи
                    'ВЕС +/-', '№ ДОК', 'ПЕРЕВОЗЧИК','№ АВТО','ТАРИФ','Т/КМ', 'СУММА', #Транспорт
                    'ФИНАНС ИТОГ', 'ПРИМЕЧАНИЕ', 'ДАТА', 'ПРИХОД', 'РАСХОД', 'ИТОГ' ];
    
    $db_table_names = Schema::getColumnListing('purchase_sale_logs');
    array_shift($db_table_names); 
    array_pop($db_table_names);
    array_pop($db_table_names);                                               
@endphp

@section('content')
   
    <div class="flex gap-5 mt-10">   
        <div class="overflow-x-auto h-[calc(100vh-60px)] flex-1 min-w-0">

            <table class="divide-y divide-gray-200 min-w-1600px border">
                <thead>         
                            <tr>
                                <th colspan="8" class="px-6 py-3 bg-green-200 text-center text-sm font-bold text-green-900 border-b border-green-300">
                                    ПОКУПКИ
                                </th>

                                <th colspan="7" class="px-6 py-3 bg-blue-200 text-center text-sm font-bold text-blue-900 border-b border-blue-300">
                                    ПРОДАЖИ
                                </th>

                                <th colspan="7" class="px-6 py-3 bg-yellow-200 text-center text-sm font-bold text-yellow-900 border-b border-yellow-300">
                                    ТРАНСПОРТ
                                </th>

                                <th colspan="6" class="px-6 py-3 bg-gray-200 text-center text-sm font-bold text-gray-900 border-b border-gray-300">
                                    ФИНАНСЫ
                                </th>
                            </tr>
                        
                    @php
                        foreach ($db_table_names as $index => $table_name) {
                            $table_name = $table_names[$index];
                            echo "<th class='px-6 py-3 bg-green-100 text-left text-xs font-semibold text-green-800 uppercase tracking-wider border-b border-green-200'>$table_name</th>";
                        } 
                    @endphp
    
                </thead>

                <tbody>
                    @foreach ($data_table as $data)
                        <tr>
                            @foreach ($db_table_names as $db_table_name)
                                <td class="px-6 py-4 text-sm text-gray-700 border-b border-gray-200 bg-white hover:bg-gray-100 transition-colors duration-150">{{ $data->$db_table_name }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>   
        </div>

        <div class="flex">
            <form action="{{ route('purchaseSaleLog.store') }}" id="add_form" method="POST" class="bg-white shadow-md rounded-xl p-6 w-106 space-y-15">
                @csrf
             {{------------------------------------------------------------ПОКУПКИ---------------------------------------------------------- --}}
            <div class="w-full rounded-md bg-green-300 h-10 flex justify-center items-center">
                <h1 class=" text-green-600">ПОКУПКИ</h1>
            </div>

             <div class="flex flex-col gap-4">
                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="purchases_date" class="block text-sm font-medium text-gray-700">ДАТА ПОКУПКИ</label>
                    <input type="date" name="purchases_date" id="purchases_date" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="purchases_document_num" class="block text-sm font-medium text-gray-700">№ ДОКУМЕНТА</label>
                    <input type="text" name="purchases_document_num" id="purchases_document_num" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="loading_point" class="block text-sm font-medium text-gray-700">ПУНКТ ЗАГРУЗКИ</label>
                    <input type="text" name="loading_point" id="loading_point" class="border rounded-md px-3 py-2 w-2em">
                </div>
                
                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="supplier" class="block text-sm font-medium text-gray-700">ПОСТАВЩИК</label>
                    <input type="text" name="supplier" id="supplier" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="culture" class="block text-sm font-medium text-gray-700">КУЛЬТУРА</label>
                    <input type="text" name="culture" id="culture" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="purchases_quantity" class="block text-sm font-medium text-gray-700">КОЛ-ВО</label>
                    <input type="number" name="purchases_quantity" id="purchases_quantity" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="purchases_price" class="block text-sm font-medium text-gray-700">ЦЕНА</label>
                    <input type="number" step="0.01" name="purchases_price" id="purchases_price" class="border rounded-md px-3 py-2 w-2em">
                </div>   

                 <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="purchases_summ" class="block text-sm font-medium text-gray-700">СУММА</label>
                    <input type="number" step="0.01" name="purchases_summ" id="purchases_summ" class="border rounded-md px-3 py-2 w-2em">
                </div>
            </div>
            
                {{-- -----------------------------------------------------------ПРОДАЖИ---------------------------------------------------------- --}}
            <div class="w-full rounded-md bg-green-300 h-10 flex justify-center items-center">
                  <h1 class="text-center text-green-600">ПРОДАЖИ</h1>    
            </div>
            
            <div class="flex flex-col gap-4">
                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="sales_date" class="block text-sm font-medium text-gray-700">ДАТА ПРОДАЖИ</label>
                    <input type="date" name="sales_date" id="sales_date" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="sales_document_num" class="block text-sm font-medium text-gray-700">№ ДОКУМЕНТА</label>
                    <input type="text" name="sales_document_num" id="sales_document_num" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="unloading_point" class="block text-sm font-medium text-gray-700">ПУНКТ РАЗГРУЗКИ</label>
                    <input type="text" name="unloading_point" id="unloading_point" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="customer" class="block text-sm font-medium text-gray-700">ПОКУПАТЕЛЬ</label>
                    <input type="text" name="customer" id="customer" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="sales_quantity" class="block text-sm font-medium text-gray-700">КОЛ-ВО</label>
                    <input type="number" name="sales_quantity" id="sales_quantity" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="sales_price" class="block text-sm font-medium text-gray-700">ЦЕНА</label>
                    <input type="number" step="0.01" name="sales_price" id="sales_price" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="sales_summ" class="block text-sm font-medium text-gray-700">СУММА</label>
                    <input type="number" step="0.01" name="sales_summ" id="sales_summ" class="border rounded-md px-3 py-2 w-2em">
                </div>
            </div>

                {{-- -----------------------------------------------------------ТРАНСПОРТ---------------------------------------------------------- --}}
            <div class="w-full rounded-md bg-green-300 h-10 flex justify-center items-center">
                <h1 class="text-center text-green-600">ТРАНСПОРТ</h1>        
            </div>
            
            <div class="flex flex-col gap-4">
                <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="weight" class="block text-sm font-medium text-gray-700">ВЕС+/-</label>
                    <input type="number" step="0.01" name="weight" id="weight" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="transport_document_num" class="block text-sm font-medium text-gray-700">№ ДОКУМЕНТА</label>
                    <input type="text" name="transport_document_num" id="transport_document_num" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="carier" class="block text-sm font-medium text-gray-700">ПЕРЕВОЗЧИК</label>
                    <input type="text" name="carier" id="carier" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="auto_num" class="block text-sm font-medium text-gray-700">№ АВТОМОБИЛЯ</label>
                    <input type="text" name="auto_num" id="auto_num" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="rate" class="block text-sm font-medium text-gray-700">ТАРИФ</label>
                    <input type="number" step="0.01" name="rate" id="rate" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="t_km" class="block text-sm font-medium text-gray-700">Т/КМ</label>
                    <input type="number" step="0.01" name="t_km" id="t_km" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="transport_summ" class="block text-sm font-medium text-gray-700">СУММА</label>
                    <input type="number" step="0.01" name="transport_summ" id="transport_summ" class="border rounded-md px-3 py-2 w-2em">
                </div>
            </div>

                {{-- -----------------------------------------------------------ФИНАНСЫ---------------------------------------------------------- --}}
            <div class="w-full rounded-md bg-green-300 h-10 flex justify-center items-center">
                  <h1 class="text-center text-green-600">ФИНАНСЫ</h1>    
            </div>

            <div class="flex flex-col gap-4">
                <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="total_summ" class="block text-sm font-medium text-gray-700">ФИНАНСОВЫЙ ИТОГ</label>
                    <input type="number" step="0.01" name="total_summ" id="total_summ" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="note" class="block text-sm font-medium text-gray-700">ПРИМЕЧАНИЕ</label>
                    <input type="text" name="note" id="note" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="bank_data" class="block text-sm font-medium text-gray-700">ДАТА ПОСТУПЛЕНИЯ</label>
                    <input type="date" name="bank_data" id="bank_data" class="border rounded-md px-3 py-2 w-2em">
                </div>

                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="incomes" class="block text-sm font-medium text-gray-700">ПРИХОД</label>
                    <input type="number" step="0.01" name="incomes" id="incomes" class="border rounded-md px-3 py-2 w-2em">
                </div>

                  <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="expences" class="block text-sm font-medium text-gray-700">РАСХОД</label>
                    <input type="number" step="0.01" name="expences" id="expences" class="border rounded-md px-3 py-2 w-2em">
                </div>

                 <div class="flex-row gap-5 items-center justify-between hidden">
                    <label for="result" class="block text-sm font-medium text-gray-700">ИТОГ</label>
                    <input type="number" step="0.01" name="result" id="result" class="border rounded-md px-3 py-2 w-2em">
                </div>
            </div>

            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-md hover:bg-green-600 transition-colors duration-150">Добавить запись</button>
            </form>
        </div>

    </div>
@endsection