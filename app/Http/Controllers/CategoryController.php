<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->orderBy('type', 'DESC')
            ->latest()
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     * PHƯƠNG THỨC BỊ THIẾU ĐÃ ĐƯỢC BỔ SUNG Ở ĐÂY
     */


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        // Gán tạm user_id, sau này sẽ thay bằng user đang đăng nhập
        $validatedData['user_id'] = auth()->id();

        $category = Category::create($validatedData);

        // Trả về JSON chứa thông báo thành công và dữ liệu của category mới
        return response()->json([
            'success' => 'Tạo danh mục thành công!',
            'category' => $category
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // Trả về dữ liệu JSON cho AJAX request
        return response()->json($category);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $category->update($request->all());

        // Trả về JSON để báo thành công
        return response()->json(['success' => 'Cập nhật danh mục thành công!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        // Trả về JSON để báo thành công
        return response()->json(['success' => 'Xóa danh mục thành công!']);
    }
}