<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductValidation;
use App\Http\Resources\ProdeuctResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(ProductValidation $productvalidation)
    {
        $Product = Product::create($productvalidation->except('image_url'));
        $image_url = Storage::putFile('products',$productvalidation->image_url);
        return response()->json([
            'message' => 'create has been successfully',
            'data' =>new ProdeuctResource($Product)
        ]);
    }

    public function show(Product $product)

    {

        return response()->json([
            'message' => 'sortreviews has been fetch successfully',
            'data' => new ProdeuctResource($product)
        ]);
    }

    public function update(Product $product,ProductValidation $productvalidation  )
    {
        $product->update($productvalidation->all());
        $product = Product::find($product->id);
        return response()->json([
            'message' => 'update has been successfully',
            'data' =>new ProdeuctResource($product)
        ]);
    }

    public function delete(Product $product)
    {
        $product->delete();
        return response()->json([
            'message' => 'delete has been successfully',
            'data' => new ProdeuctResource($product)
        ]);
    }
}
