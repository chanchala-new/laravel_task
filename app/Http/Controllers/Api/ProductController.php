<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'brands' => 'required|array|min:1',
            'brands.*.name' => 'required|string|max:255',
            'brands.*.detail' => 'nullable|string',
            'brands.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'brands.*.price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Create product
        $product = Product::create([
            'seller_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Loop through brands
        foreach ($request->brands as $brandData) {
            // Handle image upload
            $imagePath = null;
            if (isset($brandData['image'])) {
                $imagePath = $brandData['image']->store('brands', 'public');
            }

            $product->brands()->create([
                'name' => $brandData['name'],
                'detail' => $brandData['detail'] ?? null,
                'image' => $imagePath,
                'price' => $brandData['price'],
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully',
            'product' => $product->load('brands')
        ]);
    }
}
