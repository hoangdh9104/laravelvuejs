<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Product::with(['category', 'brand'])->get();
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
                'img_url' => 'nullable|max:2048',
            ]);

            $product = Product::create($data);

            return response()->json(
                [
                    'message' => 'product created succesfully',
                    'data' => $product,
                ],
                201
            );
        } catch (ValidationException $e) {
            return response()->json([
                'errors' => $e->errors()
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lỗi server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
                'img_url' => 'nullable|max:2048',
            ]);

            $product->update($data);

            return response()->json(
                [
                    'message' => 'product created succesfully',
                    'data' => $product,
                ],
                201
            );
        } catch (ValidationException $e) {
            return response()->json([
                'errors' => $e->errors()
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lỗi server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = Product::findOrFail($id);


            $product->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Delete successfully",
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => "product not found",
                ],
                404
            );
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => "Faild" . ($e->getMessage()),
            ], 500);
        }
    }
}
