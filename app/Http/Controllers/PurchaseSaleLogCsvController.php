<?php

namespace App\Http\Controllers\Schema;
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Schema;

use Illuminate\Http\Request;
use App\Models\PurchasesSaleLog;
use PhpParser\Node\Expr\Print_;
use \DateTime;

class PurchaseSaleLogCsvController extends Controller
{
    public function show()
    {
        return view('dashboard/import'); 
    }

    public function store(Request $request)
    {
        $table_params = Schema::getColumnListing('purchase_sale_logs');

        foreach($table_params as $param){
            $table_types[] = Schema::getColumnType('purchase_sale_logs', $param);          
        }
        
        array_shift($table_types);
        array_shift($table_params); 
        array_pop($table_params);
        array_pop($table_params);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        $toFloat = fn($value) => is_numeric($value) ? (float)$value : null;
        $toInt  =  fn($value) => is_numeric($value) ? (int)$value : null;

        $toDate = fn ($value) => ($value = trim((string)$value)) !== '' && ($d = DateTime::createFromFormat('!d/m/y', $value)) ? $d->format('Y-m-d'): null;
        
        $get      = fn($row, $index) => $row[$index] ?? null;

        if (($handle = fopen($file->getRealPath(), "r")) !== FALSE) {
        $whole_array = [];

        while (($data = fgetcsv($handle)) !== FALSE) {
                $whole_array[] = $data;
            };              
        }    

        foreach($whole_array as $row_index => $row_array){
            $new_row = [];
            array_shift($row_array);
            foreach($row_array as $elem_index => $elem){
                       
                $elem = str_replace(',', '', $elem);
             
                switch ($table_types[$elem_index]) {
                    case 'decimal':
                        $elem = $toFloat($elem);
                        break;

                    case 'date':
                        $elem = $toDate($elem);
                        break;

                    case 'int':
                        $elem = $toInt($elem);
                        break;
                }

                 
                $new_row[$table_params[$elem_index]] = $elem;
                }

                PurchasesSaleLog::create($new_row);                               
        }
      
        fclose($handle);

        // return back()->with('success', 'CSV импортирован успешно!');
        }
        
    }
    


