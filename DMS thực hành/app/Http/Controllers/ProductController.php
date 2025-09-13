<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id','desc')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'ProductType' => ['required','max:3','regex:/^[A-Za-z0-9]+$/'],
            'ProductCode' => ['required','max:6','regex:/^[A-Za-z0-9]+$/'],
            'ProductName' => ['nullable','max:50'],
            'Quantity' => ['numeric','min:0'],
            'Note' => ['nullable','max:60'],
        ];

        $messages = [
            'ProductType.required' => 'ProductType is required.',
            'ProductCode.required' => 'ProductCode is required.',
            'ProductType.regex' => 'ProductType must not contain special characters.',
            'ProductCode.regex' => 'ProductCode must not contain special characters.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Product::create($request->only(['ProductType','ProductCode','ProductName','Quantity','Note']));

        return redirect()->route('products.index')->with('success','Product added successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'ProductType' => ['required','max:3','regex:/^[A-Za-z0-9]+$/'],
            'ProductCode' => ['required','max:6','regex:/^[A-Za-z0-9]+$/'],
            'ProductName' => ['nullable','max:50'],
            'Quantity' => ['numeric','min:0'],
            'Note' => ['nullable','max:60'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $product = Product::findOrFail($id);
        $product->update($request->only(['ProductType','ProductCode','ProductName','Quantity','Note']));

        return redirect()->route('products.index')->with('success','Product updated successfully.');
    }

    public function report()
    {
        $report = Product::select('ProductType', \DB::raw('SUM(Quantity) as total'))
                    ->groupBy('ProductType')
                    ->get();

        return view('products.report', compact('report'));
    }
}
