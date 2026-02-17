<form action="{{ route('purchaseSaleLog.index') }}" method="GET" class="space-y-6 text-sm">

                            {{-- Кнопки применения и сброса --}}
                            <div class="flex gap-3 pt-4 border-t">
                                <button type="submit" class="flex-1 bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition duration-200">Применить</button>
                                <a href="{{ route('purchaseSaleLog.index') }}" class="flex-1 text-center bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition duration-200">Сбросить</a>
                            </div>

                            {{-- Фильтр Покупок --}}
                            <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Фильтр покупок</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label for="purchases_date_from" class="text-sm font-medium text-gray-600 mb-1">С какого числа</label>
                                        <input type="date" name="purchases_date_from" id="purchases_date_from" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col">
                                        <label for="purchases_date_to" class="text-sm font-medium text-gray-600 mb-1">До какого числа</label>
                                        <input type="date" name="purchases_date_to" id="purchases_date_to" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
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

                        </form>