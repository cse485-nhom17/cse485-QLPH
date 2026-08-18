<?php

namespace App\Http\Controllers;

use App\Models\AvCategory;
use Illuminate\Http\Request;

class AvCategoryController extends Controller
{
    public function index()
    {
        $categories = AvCategory::all();
        return view('av_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('av_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:255|unique:av_categories,name']);
        AvCategory::create($request->all());
        return redirect()->route('av_categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    public function edit($id)
    {
        $category = AvCategory::findOrFail($id);
        return view('av_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|max:255|unique:av_categories,name,' . $id]);
        $category = AvCategory::findOrFail($id);
        $category->update($request->all());
        return redirect()->route('av_categories.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $category = AvCategory::findOrFail($id);

        // Kiểm tra xem danh mục này có đang chứa thiết bị nào không
        if ($category->equipment()->count() > 0) {
            return redirect()->route('av_categories.index')
                             ->with('error', 'Không thể xóa vì vẫn còn thiết bị thuộc danh mục này!');
        }

        $category->delete();
        return redirect()->route('av_categories.index')->with('success', 'Đã xóa danh mục!');
    }
}