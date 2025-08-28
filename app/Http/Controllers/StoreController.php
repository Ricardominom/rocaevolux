<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\LogExcelInventory;
use App\Models\Product;
use App\Models\RecordsExcelInventory;
use App\Models\Store;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

use Carbon\Carbon;

class StoreController extends Controller
{
    protected $layout = "layouts.main";
    protected $data = array();
    public $module = 'store';
    static $per_page = '10';

    public function __construct()
    {
        parent::__construct();
        $this->model = new Store();

        $this->info = $this->model->makeInfo($this->module);
        $this->access = array();

        $this->data = array(
            'pageTitle' => "Warehouses", //$this->info['title'],
            'pageNote' => "", //$this->info['note'],
            'pageModule' => 'Warehouses',
            'return' => self::returnUrl()
        );

    }

    public function index()
    {
        $this->data['stores'] = Warehouse::where('active', '=', 1)->get();

        return view('stores.index', $this->data);
    }

    public function show(Request $request, $id = null)
    {
        if ($id != null) {
            $this->data['store'] = Warehouse::find($id);
        }

        return view('stores.show', $this->data);
    }

    public function save(Request $request)
    {
        $store = new Warehouse();

        $store->code_whs = $request->code_whs;
        $store->name = $request->name;
        $store->address = $request->address;
        $store->city = $request->city;
        $store->state = $request->state;
        $store->abbr_state = $request->abbr_state;
        $store->zip_code = $request->zip_code;
        $store->phone = $request->phone;
        $store->note = $request->note;

        $store->save();

        return Redirect::to("store")->with('messagetext', \Lang::get('core.note_success'))->with('msgstatus', 'success');
    }

    public function edit(Request $request, $id)
    {
        $this->data['store'] = Warehouse::find($id);

        return view('stores.edit', $this->data);
    }

    public function update(Request $request)
    {
        $store = Warehouse::find($request->pageID);

        $store->code_whs = $request->code_whs;
        $store->name = $request->name;
        $store->address = $request->address;
        $store->city = $request->city;
        $store->state = $request->state;
        $store->abbr_state = $request->abbr_state;
        $store->zip_code = $request->zip_code;
        $store->phone = $request->phone;
        $store->note = $request->note;

        $store->save();

        return Redirect::to("store")->with('messagetext', \Lang::get('core.note_success'))->with('msgstatus', 'success');
    }

    public function remove(Request $request) 
    {
        $store = Warehouse::find($request->id);
        $store->active = 0;
        $store->save();

        return Redirect::to("store")->with('messagetext', \Lang::get('core.note_success'))->with('msgstatus', 'success');
    }

    public function export()
    {
        
        $sourcePath = 'app/public/warehouses/files-unprocessed/export.csv';

        $path = storage_path($sourcePath);

        try {
            if (!file_exists($path)) {
                return response()->json(['error' => 'Archivo no encontrado'], 404);
            }

            $arrayExcel = array_map('str_getcsv', file($path));

            $headersExcel = $arrayExcel[0];

            array_shift($arrayExcel);

            $this->verifyIfWarehouseExists($arrayExcel);
            $this->verifyIfProductExists($arrayExcel);

            $arrayInventory = [];

            foreach ($arrayExcel as $value) {
                $idWarehouse = $this->getWarehouse($value);
                $idProduct = $this->getProduct($value);
                $model = $this->createModelInventory($value, $idWarehouse, $idProduct);

                array_push($arrayInventory, $model);
            }

            $keysInventory = array_column($arrayExcel, '0');

            $this->missingInventory($keysInventory);

            $chunkSize = 1000;

            foreach (array_chunk($arrayInventory, $chunkSize) as $chunk) {
                Inventory::upsert($chunk, ['key_inventory'], ['key_inventory', 'shade', 'caliber', 'pc_available', 'sqft_available', 'sqft_per_box', 'pcs_per_box', 'sqft_per_pallet', 'boxes_per_pallet', 'weight_per_pallet', 'active', 'updated_at']);
            }

            $date = date('Y-m-d_H-i');

            $statusMove = Storage::move(str_replace('app/', '', $sourcePath), 'public/warehouses/files-processed/export-' . $date . '.csv');

            if ($statusMove) {
                Storage::delete($sourcePath);
            }

                return response()->json(["flag" => true, "message" => "Archivo exportado exitosamente"], 201);
        } catch (\Throwable $th) {
            return response()->json(["flag" => false, "message" => "Hubo un error al procesar la solicitud"], 500);
        }
    }

    public function testFile()
    {
        if (Storage::exists('public/warehouses/files-unprocessed/export.csv')) {
            echo "El archivo existe";
        } else {
            echo "El archivo no existe";
        }
    }

    public function updateStatus()
    {
        Inventory::withoutTimestamps(function () {

            //Actualización de estatus de registros que SI se han modificado en las ultimas 24 horas
            Inventory::where('updated_at', '>=', now()->subDay())
                ->where('active', '=', 0)
                ->update(['active' => 1]);

            //Actualización de estatus de registros que NO se han modificado en las ultimas 24 horas
            Inventory::where('updated_at', '<', now()->subDay())
                ->where('active', '=', 1)
                ->update(['active' => 0]);
        });

        return response()->json(
            [
                "flag" => true
            ],
            201
        );
    }

    private function missingInventory($keysInventory)
    {
        $inv = Inventory::whereNotIn('key_inventory', $keysInventory)->get();

        foreach ($inv as $value) {
            $value->pc_available = 0;
            $value->sqft_available = 0;

            $value->save();
        }
    }

    private function createModelInventory($item, $idWarehouse, $idProduct)
    {
        $inventory = [];

        $inventory["id_product"] = $idProduct;
        $inventory["id_warehouse"] = $idWarehouse;
        $inventory["key_inventory"] = $item[0];
        $inventory["shade"] = $item[3];
        $inventory["caliber"] = $item[4];
        $inventory["pc_available"] = $item[5];
        $inventory["sqft_available"] = $item[6];
        $inventory["sqft_per_box"] = $item[12];
        $inventory["pcs_per_box"] = $item[13];
        $inventory["sqft_per_pallet"] = $item[14];
        $inventory["boxes_per_pallet"] = $item[15];
        $inventory["weight_per_pallet"] = $item[16];
        $inventory["created_at"] = Carbon::now();
        $inventory["updated_at"] = Carbon::now();
        $inventory["active"] = 1;

        return $inventory;
    }

    private function verifyIfWarehouseExists($array)
    {
        $warehousesReduce = array_reduce($array, function ($result, $item) {
            $type = intval($item[17]);
            $city = $item[1];

            if (!isset($result[$type])) {
                $result["code"][$type] = $type;
                $result["city"][$type] = $city;
            }

            return $result;
        });

        $warehouse = Warehouse::select('code_whs')->whereIn('code_whs', $warehousesReduce["code"])->pluck('code_whs')->toArray();

        $diff = array_diff($warehousesReduce["code"], $warehouse);

        foreach ($diff as $whs) {
            $this->saveWarehouse($warehousesReduce["city"][$whs], $whs);
        }
    }

    private function diffInventory($arrayExcel, $keysWarehouses)
    {
        $inventory = Inventory::select('key_inventory')->whereIn('key_inventory', $keysWarehouses)->pluck('key_inventory')->toArray();

        $diff = array_diff($keysWarehouses, $inventory);

        return array_filter($arrayExcel, function ($excel) use ($diff) {
            return in_array($excel[0], $diff);
        });
    }

    private function verifyIfProductExists($array)
    {
        $productsReduce = array_reduce($array, function ($result, $item) {
            $type = $item[2];
            if (!isset($result[$type])) {
                $result["sku"][$type] = $type;
                $result["items"][$type] = $item;
            }
            return $result;
        });

        //$products = Product::select('sku')->whereIn('sku', $productsReduce["sku"])->pluck('sku')->toArray();

        //$diff = array_diff($productsReduce["sku"], $products);

        // foreach ($diff as $prod) {
        //     $this->saveOrUpdateProduct($productsReduce["items"][$prod]);
        // }
        
        $this->saveOrUpdateProduct($productsReduce["items"]);
    }

    private function saveRecordExcelInventory($value, $headers)
    {
        $record = new RecordsExcelInventory();

        $record->key_inventory = $value[0];
        $record->record = $this->generateExcelJSON($value, $headers);

        return $record->save();
    }

    private function saveOrUpdateProduct($products)
    {
        $data = [];

        // Usa un array asociativo para evitar duplicados
        foreach ($products as $prod) {
            $sku = $prod[2];
            $data[$sku] = [
                'sku' => $sku,
                'series' => $prod[7],
                'color' => $prod[8],
                'size' => $prod[9],
                'description' => $prod[10],
                'updated_at' => now(),
            ];
        }

        // Convierte $data de vuelta a un array simple
        $data = array_values($data);

        $productsUpsert = Product::upsert(
            $data,
            ['sku'], // Campos únicos para determinar si actualizar o insertar
            ['series', 'color', 'size', 'description', 'updated_at'] // Campos a actualizar si ya existe
        );

        return $productsUpsert;
    }

    private function getProduct($value)
    {
        $product = Product::where('sku', $value[2])->first();
        return $product->id_product;
    }

    private function getWarehouse($value)
    {
        $warehouse = Warehouse::where('code_whs', $value[17])->where('active', '=', 1)->first();
        return $warehouse->id_warehouse;
    }

    private function saveWarehouse($city, $code)
    {
        $warehouse = new Warehouse();

        $warehouse->code_whs = $code;
        $warehouse->name = $city;
        $warehouse->city = $city;

        return $warehouse->save();
    }

    private function saveLogInventory($value, $headers, $status)
    {
        $log = new LogExcelInventory();

        $log->key_inventory = $value[0];
        $log->record = $this->generateExcelJSON($value, $headers);
        $log->status_record = $status;

        $log->save();
    }

    private function generateExcelJSON($value, $headers)
    {
        return json_encode([
            $headers[0] => $value[0],
            $headers[1] => $value[1],
            $headers[2] => $value[2],
            $headers[3] => $value[3],
            $headers[4] => $value[4],
            $headers[5] => $value[5],
            $headers[6] => $value[6],
            $headers[7] => $value[7],
            $headers[8] => $value[8],
            $headers[9] => $value[9],
            $headers[10] => $value[10],
            $headers[11] => $value[11],
            $headers[12] => $value[12],
            $headers[13] => $value[13],
            $headers[14] => $value[14],
            $headers[15] => $value[15],
            $headers[16] => $value[16],
            $headers[17] => $value[17],
        ]);
    }
}