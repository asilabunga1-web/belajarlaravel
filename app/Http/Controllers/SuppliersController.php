<?php

namespace App\Http\Controllers;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Suppliers::orderBy('name', 'asc')->get();
        return view('suppliers.index', compact('suppliers'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'address' =>'required',
            'phone' =>'required',
        ], [
            'name.required' => 'Name harus diisi',
            'address.required' => 'Address harus diisi',
            'phone.required' => 'phone harus diisi',
        ]);

        Suppliers::create($request->all());
        return redirect()->route('suppliers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $supplier = Suppliers::find($id);
        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $supplier = Suppliers::find($id);
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' =>'required',
            'address' =>'required',
            'phone' =>'required',
        ], [
            'name.required' => 'Name harus diisi',
            'address.required' => 'Address harus diisi',
            'phone.required' => 'phone harus diisi',
        ]);

        $supplier = Suppliers::find($id);
        $supplier->update($request->all());
        return redirect()->route('suppliers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Suppliers::find($id)->delete();
        return redirect()->back();
    }
}
