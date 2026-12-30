<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {

        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;
        $kategori = $request->kategori;


        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        if (!empty($hargamax)) $data_search = $data_search->where('harga_beli', '<=', $hargamax);
        if (!empty($kategori)) $data_search = $data_search->where('jenis', 'LIKE', $kategori);

        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        $ekstensi_foto = array('jpg', 'jpeg', 'png');
        $name_foto = $request->nama . "_" . $request->foto;

        $data_item->foto = $name_foto;

        $folder = "./uploads/".$name_foto;

        if(move_uploaded_file($name_foto, $folder)){
            http_response_code(200);
        } else{
            http_response_code(400);
        }

        $data_item->save();

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

    public function printView()
    {
        $data = MasterItem::select('kode', 'nama')->get();
        return view('master_items.index.print', compact('data'));
    }

    public function kategoriView()
    {
        return view('master_items.kategori.index');
    }

    public function kategoriSearch(Request $request)
    {

        $nama = $request->nama;
        $kategori = $request->kategori;


        $data_search = MasterItem::query();

        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($kategori)) $data_search = $data_search->where('jenis', $kategori);

        $data_search = $data_search->select('kode', 'nama')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function cetakExcel()
    {
        $data = MasterItem::select('kode', 'jenis', 'nama', 'supplier', 'laba', 'harga_beli')->get();

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="master_items.csv"',
        ];

        $callable = function() use ($data) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['No', 'Kode', 'Jenis', 'Nama', 'Supplier', 'Laba', 'Harga Beli']);

            foreach ($data as $index => $item) {
                fputcsv($output, [
                    $index + 1,
                    $item->kode,
                    $item->jenis,
                    $item->nama,
                    $item->supplier,
                    $item->laba,
                    $item->harga_beli,
                ]);
            }

            fclose($output);
        };

        return response()->stream($callable, 200, $headers);
    }
}
