<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\AvEquipment;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('equipment')->get();
        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $equipments = AvEquipment::all();
        return view('maintenances.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'av_equipment_id' => 'required|exists:av_equipment,id',
            'issue_description' => 'required',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:in_progress,completed',
        ]);

        Maintenance::create($request->all());
        return redirect()->route('maintenances.index')->with('success', 'Thêm lịch sử bảo trì thành công!');
    }

    public function edit($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $equipments = AvEquipment::all();
        return view('maintenances.edit', compact('maintenance', 'equipments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'av_equipment_id' => 'required|exists:av_equipment,id',
            'issue_description' => 'required',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:in_progress,completed',
        ]);

        $maintenance = Maintenance::findOrFail($id);
        $maintenance->update($request->all());

        return redirect()->route('maintenances.index')->with('success', 'Cập nhật bảo trì thành công!');
    }

    public function destroy($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();
        return redirect()->route('maintenances.index')->with('success', 'Đã xóa nhật ký bảo trì!');
    }
}