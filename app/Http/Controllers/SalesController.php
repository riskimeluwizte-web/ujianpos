<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sales;
use App\Models\Supplier;

class SalesController extends Controller
{
    // 1. READ: Menampilkan semua data sales
    public function index()
    {
        $sales = Sales::with('supplier')->get();
        return view('sales.index', compact('sales'));
    }

    // 2. CREATE: Menampilkan form tambah data
    public function create()
    {
        $suppliers = Supplier::all(); // Mengambil daftar supplier untuk dropdown
        return view('sales.add', compact('suppliers'));
    }

    // 3. STORE: Menyimpan data baru ke database (save.php)
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'total' => 'required|numeric',
        ]);

        Sales::create($request->all());
        return redirect()->route('sales.index')->with('success', 'Data berhasil ditambah!');
    }

    // 4. EDIT: Menampilkan form edit (edit.php)
    public function edit($id)
    {
        $sale = Sales::findOrFail($id);
        $suppliers = Supplier::all();
        return view('sales.edit', compact('sale', 'suppliers'));
    }

    // 5. UPDATE: Memperbarui data (update.php)
    public function update(Request $request, $id)
    {
        $sale = Sales::findOrFail($id);
        $sale->update($request->all());
        return redirect()->route('sales.index')->with('success', 'Data berhasil diupdate!');
    }

    // 6. DELETE: Menghapus data (delete.php)
    public function destroy($id)
    {
        $sale = Sales::findOrFail($id);
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Data berhasil dihapus!');
    }
}
