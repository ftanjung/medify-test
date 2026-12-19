<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = KategoriItem::query();

        if ($request->filled('kode')) $data_search = $data_search->where('kode', $request->kode);
        if ($request->filled('nama')) $data_search = $data_search->where('nama', 'LIKE', '%' . $request->nama . '%');

        $data_search = $data_search->select('kode', 'nama')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        $data['item'] = $method == 'new' ? [] : KategoriItem::findOrFail($id);
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = KategoriItem::where('kode', $kode)->firstOrFail();
        $data['data'] = KategoriItem::with('items')->where('kode', $kode)->firstOrFail();
        return view('kategori_items.single.index', $data);
    }

   public function formSubmit(Request $request, $method, $id = 0)
    {
    $rules = ['nama' => 'required|string|max:255'];

    if ($method == 'new') {
        $rules['kode'] = [
            'required',
            'alpha_dash',
            'max:20',
            Rule::unique('kategori_items', 'kode')->whereNull('deleted_at'),
        ];
    }

    $request->validate($rules, [
        'kode.unique' => 'Kode sudah dipakai kategori lain.',
        'kode.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan underscore.',
    ]);

    if ($method == 'new') {
        $kategori = new KategoriItem;
        $kategori->kode = $request->kode;
    } else {
        $kategori = KategoriItem::findOrFail($id);
    }

    $kategori->nama = $request->nama;
    $kategori->save();

    return redirect('kategori-items');
    }

    public function delete($id)
    {
        KategoriItem::findOrFail($id)->delete();
        return redirect('kategori-items');
    }
    
    public function pdf($id)
    {
        $data['data'] = KategoriItem::with('items')->findOrFail($id);
        $data['waktu'] = now('Asia/Jakarta')->format('d-m-Y H:i:s');
        return Pdf::loadView('kategori_items.single.pdf', $data)->download('kategori-' . $data['data']->kode . '.pdf');
    }
}