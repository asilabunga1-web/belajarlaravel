<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Suppliers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::with('suppliers')->
        orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Suppliers::orderBy('name', 'asc')->get();
        return view('products.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'name' => 'required',
            'images' => 'mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required',
            'description' => 'required',
        ]);
        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);

        $products = Products::create([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);


        return redirect()->route('products.index', $products->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Products::find($id);
        return view('products.show', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products = Products::find($id);
        $suppliers = Suppliers::all();
        return view('products.edit', compact('products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'supplier_id' => 'required',
            'name' => 'required',
            'images' => 'mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required',
            'description' => 'required',
        ], [
            'supplier_id.required' => 'Supplier ID harus diisi',
            'name.required' => 'Name harus diisi',
            'images.mimes' => 'Images harus diisi',
            'stock.required' => 'Stock harus diisi',
            'description.required' => 'Desription harus diisi',
        ]);
        $products = Products::find($id);
        $filename = $products->images;

        if ($request->hasFile('images')){
            $images = $request->file('images');
            $directory = 'images';
            $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
            Storage::disk('public')->putFileAs($directory, $images, $filename);
        }

        $products->update([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);


        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products = Products::find($id)->delete();
        return redirect()->back();
    }
}
