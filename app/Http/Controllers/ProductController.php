<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $title = "products";
        $products = Product::with('purchase')->get();
        return view('products.products', compact('title', 'products'));
    }

    public function create()
    {
        $title = "Add Product";
        $products = Purchase::get();
        return view('products.add-product', compact('title', 'products'));
    }

    public function expired()
    {
        $title = "expired Products";
        $products = Purchase::whereDate('expiry_date', '=', Carbon::now())->get();
        return view('products.expired', compact('title', 'products'));
    }

    public function outstock()
    {
        $title = "outstocked Products";
        $products = Purchase::where('quantity', '<=', 0)->get();
        return view('products.outstock', compact('title', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product' => 'required|exists:purchases,id',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0|max:100',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        Product::create([
            'purchase_id' => $request->product,
            'price' => $request->price,
            'discount' => $request->discount,
            'quantity' => $request->quantity,
            'description' => $request->description,
        ]);

        return redirect()->route('products')->with('success', 'Product added successfully!');
    }

    public function show(Request $request, $id)
    {
        $title = "Edit Product";
        $product = Product::find($id);
        $purchased_products = Purchase::get();
        return view('products.edit-product', compact('title', 'product', 'purchased_products'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product' => 'required|exists:purchases,id',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0|max:100',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $product->update([
                'purchase_id' => $request->product,
                'price' => $request->price,
                'discount' => $request->discount,
                'quantity' => $request->quantity,
                'description' => $request->description,
            ]);

            $notification = ['success' => "Medicine updated successfully!"];
        } catch (\Throwable $th) {
            $notification = ['error' => "Oops! Something went wrong, please try again."];
        }

        return redirect()->route('products')->with($notification);
    }

    public function destroy(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->delete();

        $notification = ['success' => "Product has been deleted"];
        return back()->with($notification);
    }
}
