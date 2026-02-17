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




<div class="flex gap-5 mt-10 justify-between">  

    <div class="overflow-x-auto h-[calc(100vh-60px)] ">

      
        <div class="flex flex-row gap-3">
            {{-- Кнопка с выбором колонок --}}
            <div x-data="{ open: false }">
                {{-- Раздел с кнопкой открытия --}}
                <div class="w-10 h-10 bg-gray-200 flex justify-center items-center rounded-lg cursor-pointer mb-3 shadow-lg">
                    <button @click="open = !open">
                        <img src="{{ asset('gear.png') }}" alt="gear" class="w-8 h-8 cursor-pointer">
                    </button>
                </div>

                {{-- Раздел с фильтром --}}
                <div x-show="open" class="fixed inset-0 bg-black/50 z-40 flex justify-center items-start pt-20 px-4">
                    
                    {{-- Контейнер самой формы --}}
                    <div class="w-full max-w-4xl bg-white rounded-lg shadow-lg p-6 overflow-auto max-h-[90vh]">
                        
                        {{-- Раздел с кнопкой закрытия --}}
                        <div class="flex justify-end mb-4">
                            <button @click="open = !open" class="w-10 h-10 bg-gray-200 flex justify-center items-center rounded-lg shadow-lg">
                                <img src="{{ asset('close.png') }}" alt="close" class="w-6 h-6 cursor-pointer">
                            </button>
                        </div>
                        
                        <form method="GET" action="{{ route('purchaseSaleLog.index') }}" class="space-y-6 text-sm">

                            <h2 class="text-lg font-semibold border-b pb-2 mb-4">Выбор колонок</h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                                {{-- ПОКУПКИ --}}
                                <div class="border rounded-lg p-3 shadow-sm">
                                    <h3 class="font-semibold text-green-600 mb-3">Покупки</h3>
                                    <div class="flex flex-col gap-2">
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="purchases_date" {{ in_array('purchases_date', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Дата
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="purchases_document_num" {{ in_array('purchases_document_num', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            № ДОК
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="loading_point" {{ in_array('loading_point', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Загрузка
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="supplier" {{ in_array('supplier', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Поставщик
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="culture" {{ in_array('culture', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Культура
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="purchases_quantity" {{ in_array('purchases_quantity', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Кол-во
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="purchases_price" {{ in_array('purchases_price', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Цена
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="purchases_summ" {{ in_array('purchases_summ', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Сумма
                                        </label>
                                    </div>
                                </div>

                                {{-- ПРОДАЖИ --}}
                                <div class="border rounded-lg p-3 shadow-sm">
                                    <h3 class="font-semibold text-blue-600 mb-3">Продажи</h3>
                                    <div class="flex flex-col gap-2">
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="sales_date" {{ in_array('sales_date', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Дата
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="sales_document_num" {{ in_array('sales_document_num', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            № ДОК
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="unloading_point" {{ in_array('unloading_point', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Выгрузка
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="customer" {{ in_array('customer', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Покупатель
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="sales_quantity" {{ in_array('sales_quantity', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Кол-во
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="sales_price" {{ in_array('sales_price', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Цена
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="sales_summ" {{ in_array('sales_summ', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Сумма
                                        </label>
                                    </div>
                                </div>

                                {{-- ТРАНСПОРТ --}}
                                <div class="border rounded-lg p-3 shadow-sm">
                                    <h3 class="font-semibold text-yellow-600 mb-3">Транспорт</h3>
                                    <div class="flex flex-col gap-2">
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="weight" {{ in_array('weight', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Вес
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="transport_document_num" {{ in_array('transport_document_num', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            № ДОК
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="carier" {{ in_array('carier', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Перевозчик
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="auto_num" {{ in_array('auto_num', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Авто
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="rate" {{ in_array('rate', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Тариф
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="t_km" {{ in_array('t_km', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Т/КМ
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="transport_summ" {{ in_array('transport_summ', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Сумма
                                        </label>
                                    </div>
                                </div>

                                {{-- ФИНАНСЫ --}}
                                <div class="border rounded-lg p-3 shadow-sm">
                                    <h3 class="font-semibold text-purple-600 mb-3">Финансы</h3>
                                    <div class="flex flex-col gap-2">
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="total_summ" {{ in_array('total_summ', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Итог
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="note" {{ in_array('note', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Примечание
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="bank_date" {{ in_array('bank_date', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Дата
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="incomes" {{ in_array('incomes', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Приход
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="expences" {{ in_array('expences', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Расход
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="columns[]" value="result" {{ in_array('result', request('columns', [])) ? 'checked' : '' }} class="w-4 h-4">
                                            Итог
                                        </label>
                                    </div>
                                </div>

                            </div>

                            {{-- Кнопки --}}
                            <div class="flex gap-3 mt-6 pt-4 border-t">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">Применить</button>
                                <a href="{{ route('workspace.index', request()->except('columns')) }}"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md">
                                Сбросить колонки
                                </a>
                            </div>
                             {{-- Скрытые поля для фильтров --}}
                            @foreach(request()->except('columns') as $key => $value)
                                @if(is_array($value))
                                    @foreach($value as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                        </form>
                    </div>
                </div>
            </div>

            {{-- Кнопка с фильтрацией --}}
            <div x-data="{ open: false }">
                {{-- Раздел с кнопкой открытия --}}
                <div class="w-10 h-10 bg-gray-200 flex justify-center items-center rounded-lg cursor-pointer mb-3 shadow-lg">
                    <button @click="open = !open">
                        <img src="{{ asset('filters.png') }}" alt="gear" class="w-8 h-8 cursor-pointer">
                    </button>
                </div>

                {{-- Раздел с фильтром --}}
                <div x-show="open" class="fixed inset-0 bg-black/50 z-40 flex justify-center items-start pt-20 px-4">
                    <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg p-6 overflow-auto max-h-[90vh]">

                        {{-- Кнопка закрытия --}}
                        <div class="flex justify-end mb-4">
                            <button @click="open = !open" class="w-10 h-10 bg-gray-200 flex justify-center items-center rounded-lg shadow-lg">
                                <img src="{{ asset('close.png') }}" alt="close" class="w-6 h-6 cursor-pointer">
                            </button>
                        </div>

                        <form action="{{ route('purchaseSaleLog.index') }}" method="GET" class="space-y-6 text-sm">

                            {{-- Кнопки применения и сброса --}}
                            <div class="flex gap-3 pt-4 border-t">
                                <button type="submit" class="flex-1 bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition duration-200">Применить</button>
                                <a href="{{ route('workspace.index', ['columns' => request('columns', [])]) }}"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md">
                                Сбросить фильтры
                                </a>
                            </div>

                            {{-- Фильтр Покупок --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр покупок</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label for="purchases_date_from" class="text-sm font-medium text-gray-600 mb-1">С какого числа</label>
                                        <input type="date" name="purchases_date_from" id="purchases_date_from" value="{{ request('purchases_date_from') }}" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col">
                                        <label for="purchases_date_to" class="text-sm font-medium text-gray-600 mb-1">До какого числа</label>
                                        <input type="date" name="purchases_date_to" id="purchases_date_to"  value="{{ request('purchases_date_to') }}" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <label for="purchases_document_num" class="text-sm font-medium text-gray-600 mb-1">Покупка № документа</label>
                                    <input type="text" name="purchases_document_num" id="purchases_document_num" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="loading_point" class="text-sm font-medium text-gray-600 mb-1">Пункт загрузки</label>
                                    <input type="text" name="loading_point" id="loading_point" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="supplier" class="text-sm font-medium text-gray-600 mb-1">Поставщик</label>
                                    <input type="text" name="supplier" id="supplier" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="culture" class="text-sm font-medium text-gray-600 mb-1">Культура</label>
                                    <input type="text" name="culture" id="culture" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Количество</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" name="purchases_quantity_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" name="purchases_quantity_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Цена</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="purchases_price_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="purchases_price_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Сумма</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="purchases_summ_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="purchases_summ_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Фильтр Продаж --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр продаж</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label for="sales_date_from" class="text-sm font-medium text-gray-600 mb-1">С какого числа</label>
                                        <input type="date" name="sales_date_from" id="sales_date_from" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col">
                                        <label for="sales_date_to" class="text-sm font-medium text-gray-600 mb-1">До какого числа</label>
                                        <input type="date" name="sales_date_to" id="sales_date_to" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <label for="sales_document_num" class="text-sm font-medium text-gray-600 mb-1">Продажа № документа</label>
                                    <input type="text" name="sales_document_num" id="sales_document_num" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="unloading_point" class="text-sm font-medium text-gray-600 mb-1">Пункт выгрузки</label>
                                    <input type="text" name="unloading_point" id="unloading_point" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="customer" class="text-sm font-medium text-gray-600 mb-1">Покупатель</label>
                                    <input type="text" name="customer" id="customer" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Количество</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" name="sales_quantity_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" name="sales_quantity_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Цена</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="sales_price_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="sales_price_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Сумма</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="sales_summ_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="sales_summ_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Фильтр Транспорта --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр транспорта</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Вес +/-</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="weight_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="weight_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <label for="transport_document_num" class="text-sm font-medium text-gray-600 mb-1">Транспорт № документа</label>
                                    <input type="text" name="transport_document_num" id="transport_document_num" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="carier" class="text-sm font-medium text-gray-600 mb-1">Перевозчик</label>
                                    <input type="text" name="carier" id="carier" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div class="flex flex-col">
                                    <label for="auto_num" class="text-sm font-medium text-gray-600 mb-1">Номер автомобиля</label>
                                    <input type="text" name="auto_num" id="auto_num" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Тариф</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="rate_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="rate_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Т/КМ</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="t_km_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="t_km_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Фильтр Финансов --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр финансов</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Финансовый итог</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="total_summ_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="total_summ_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <label for="note" class="text-sm font-medium text-gray-600 mb-1">Примечание</label>
                                    <input type="text" name="note" id="note" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                </div>
                            </div>

                            {{-- Фильтр Банка --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр банка</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label for="bank_date_from" class="text-sm font-medium text-gray-600 mb-1">С какого числа</label>
                                        <input type="date" name="bank_date_from" id="bank_date_from" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col">
                                        <label for="bank_date_to" class="text-sm font-medium text-gray-600 mb-1">До какого числа</label>
                                        <input type="date" name="bank_date_to" id="bank_date_to" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Приход</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="incomes_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="incomes_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Расход</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="expences_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="expences_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-600 mb-2 block">Итог</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="number" step="0.01" name="result_from" placeholder="От" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                        <input type="number" step="0.01" name="result_to" placeholder="До" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            @foreach(request('columns', []) as $col)
                                <input type="hidden" name="columns[]" value="{{ $col }}">
                            @endforeach
                        </form>
                    </div>
                </div>
            </div>

        </div>



        <table class="w-max table-auto divide-y divide-gray-200 border">
            <thead>   
                @if(empty($columns))    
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

                    <th colspan="2" class="px-6 py-3 bg-gray-200 text-center text-sm font-bold text-gray-900 border-b border-gray-300">
                        ФИНАНСЫ
                    </th>

                    <th colspan="4" class="px-6 py-3 bg-pink-200 text-center text-sm font-bold text-gray-900 border-b border-gray-300">
                        БАНК
                    </th>

                </tr>
                @else 
                @endif    
                <tr>      
               @if(!empty($columns))
                    @foreach($columns as $column)
                        <th class="px-6 py-3 bg-green-100 text-left text-xs font-semibold text-green-800 uppercase tracking-wider border-b border-green-200">
                            {{ $columnLabels[$column] ?? $column }}
                        </th>
                    @endforeach
                @else
                    @php
                        foreach ($db_table_names as $index => $table_name) {
                            $table_name = $table_names[$index];
                            echo "<th class='px-6 py-3 bg-green-100 text-left text-xs font-semibold text-green-800 uppercase tracking-wider border-b border-green-200'>$table_name</th>";
                        }
                    @endphp
                @endif
                </tr>
        
            </thead>

            <tbody>
                @foreach ($data_table as $data)
                    <tr>

                        @if(!empty($columns))
                            @foreach ($columns as $column)
                                <td class="px-3 py-4 text-sm text-gray-700 border-b border-gray-200 bg-white hover:bg-gray-100 transition-colors duration-150">
                                    {{ $data->$column }}
                                </td>
                            @endforeach
                        @else
                            @foreach ($db_table_names as $db_table_name)
                                <td class="px-3 py-4 text-sm text-gray-700 border-b border-gray-200 bg-white hover:bg-gray-100 transition-colors duration-150">
                                    {{ $data->$db_table_name }}
                                </td>
                            @endforeach
                        @endif

                    </tr>
                @endforeach
            </tbody>
        </table>   
    </div>

        <div class="flex">
        {{-- Форма добавления --}}
        <form action="{{ route('purchaseSaleLog.store') }}" id="add_form" method="POST" class="bg-white shadow-md rounded-xl p-6 w-106 space-y-15">
                @csrf
             {{------------------------------------------------------------ПОКУПКИ---------------------------------------------------------- --}}
            <div class="w-full rounded-md bg-green-300 h-10 flex justify-center items-center">
                <h1 class=" text-green-600">ПОКУПКИ</h1>
            </div>

             <div class="flex flex-col gap-4">
                <div class="flex flex-row gap-5 items-center justify-between">
                    <label for="purchases_date" class="block text-sm font-medium text-gray-700">ДАТА ПОКУПКИ</label>
                    <input type="date" name="purchases_date" @error('purchases_date') @enderror id="purchases_date"  class="border rounded-md px-3 py-2 w-2em">
                    @error('purchases_date')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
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