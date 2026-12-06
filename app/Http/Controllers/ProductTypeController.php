<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    public function create()
    {
        $productTypes = ProductType::with('sizes')->orderBy('name')->get();

        return view('production.products.create', compact('productTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_types,name'],
        ]);

        $productType = ProductType::create([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('production.sizes')
            ->with('success', "Product '{$productType->name}' added successfully. Add its sizes before recording production.");
    }
}