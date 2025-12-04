<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Category::all();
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
            ]);

            $category = Category::create($data);

            return response()->json(
                [
                    'message' => 'Category created succesfully',
                    'data' => $category,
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
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        try {
            $data = $request->validate([
                'name' => ['required', 'string'],
                'description' => 'nullable|string',
            ]);

            $category->update($data);   

            return response()->json(
                [
                    'message' => 'Category updated succesfully',
                    'data' => $category,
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
            $category = Category::findOrFail($id);

            $category->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Delete successfully",
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => "Category not found",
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
