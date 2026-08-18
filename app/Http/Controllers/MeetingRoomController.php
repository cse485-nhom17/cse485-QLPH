<?php

namespace App\Http\Controllers;

use App\Models\MeetingRoom;
use Illuminate\Http\Request;

class MeetingRoomController extends Controller
{
    // 1. Hiển thị danh sách
    public function index()
    {
        $rooms = MeetingRoom::all();
        return view('meeting_rooms.index', compact('rooms'));
    }

    // 2. Hiển thị Form thêm mới
    public function create()
    {
        return view('meeting_rooms.create');
    }

    // 3. Xử lý lưu dữ liệu (Có Validation chuẩn)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:meeting_rooms,name|max:255',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'status' => 'required|in:available,maintenance',
        ], [
            'name.required' => 'Vui lòng nhập tên phòng',
            'name.unique' => 'Tên phòng đã tồn tại',
            'capacity.min' => 'Sức chứa ít nhất phải là 1',
        ]);

        MeetingRoom::create($request->all());
        return redirect()->route('meeting_rooms.index')->with('success', 'Thêm phòng thành công!');
    }

    // 4. Hiển thị Form cập nhật thông tin phòng
    public function edit($id)
    {
        $room = MeetingRoom::findOrFail($id);
        return view('meeting_rooms.edit', compact('room'));
    }

    // 5. Xử lý lưu dữ liệu cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255|unique:meeting_rooms,name,' . $id,
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'status' => 'required|in:available,maintenance',
        ], [
            'name.required' => 'Vui lòng nhập tên phòng',
            'name.unique' => 'Tên phòng đã tồn tại',
            'capacity.min' => 'Sức chứa ít nhất phải là 1',
        ]);

        $room = MeetingRoom::findOrFail($id);
        $room->update($request->all());

        return redirect()->route('meeting_rooms.index')->with('success', 'Cập nhật phòng họp thành công!');
    }

    // 6. Xóa an toàn
    public function destroy(MeetingRoom $meetingRoom)
    {
        // Kiểm tra xem phòng có đang được đặt không (Người bạn cùng nhóm sẽ thêm quan hệ này sau)
        // Hiện tại cứ cho xóa bình thường
        $meetingRoom->delete();
        return redirect()->route('meeting_rooms.index')->with('success', 'Đã xóa phòng họp!');
    }
}