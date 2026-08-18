<?php

namespace App\Http\Controllers;

use App\Models\AvEquipment;
use App\Models\AvCategory;
use Illuminate\Http\Request;

class AvEquipmentController extends Controller
{
    public function index()
    {
        // Lấy danh sách thiết bị kèm theo thông tin danh mục của nó
        $equipments = AvEquipment::with('category')->get();
        return view('av_equipment.index', compact('equipments'));
    }

    public function create()
    {
        // Lấy danh sách danh mục để người dùng chọn khi thêm thiết bị
        $categories = AvCategory::all();
        return view('av_equipment.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'code' => 'required|max:255|unique:av_equipment,code', // Đã thêm validate cho mã thiết bị
            'category_id' => 'required|exists:av_categories,id',
            'status' => 'required|in:active,maintenance,broken',
        ]);

        AvEquipment::create($request->all());
        return redirect()->route('av_equipment.index')->with('success', 'Thêm thiết bị thành công!');
    }

    public function edit($id)
    {
        $equipment = AvEquipment::findOrFail($id);
        $categories = AvCategory::all();
        return view('av_equipment.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'code' => 'required|max:255|unique:av_equipment,code,' . $id, // Đã thêm validate cho mã thiết bị (loại trừ ID hiện tại)
            'category_id' => 'required|exists:av_categories,id',
            'status' => 'required|in:active,maintenance,broken',
        ]);

        $equipment = AvEquipment::findOrFail($id);
        $equipment->update($request->all());

        return redirect()->route('av_equipment.index')->with('success', 'Cập nhật thiết bị thành công!');
    }

    public function destroy($id)
    {
        $equipment = AvEquipment::findOrFail($id);
        $equipment->delete();
        return redirect()->route('av_equipment.index')->with('success', 'Đã xóa thiết bị!');
    }
}