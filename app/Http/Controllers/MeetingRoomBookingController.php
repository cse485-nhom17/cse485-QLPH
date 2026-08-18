<?php

namespace App\Http\Controllers;

use App\Models\MeetingRoomBooking;
use App\Models\MeetingRoom;
use Illuminate\Http\Request;

class MeetingRoomBookingController extends Controller
{
    public function index()
    {
        $bookings = MeetingRoomBooking::with('room')->get();
        return view('meeting_room_bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = MeetingRoom::all();
        return view('meeting_room_bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'meeting_room_id' => 'required|exists:meeting_rooms,id',
            'requester_name' => 'required|max:255',
            'title' => 'required|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:pending,approved,cancelled',
        ]);

        MeetingRoomBooking::create($request->all());
        return redirect()->route('meeting_room_bookings.index')->with('success', 'Đặt phòng thành công!');
    }

    public function edit($id)
    {
        $booking = MeetingRoomBooking::findOrFail($id);
        $rooms = MeetingRoom::all();
        return view('meeting_room_bookings.edit', compact('booking', 'rooms'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'meeting_room_id' => 'required|exists:meeting_rooms,id',
            'requester_name' => 'required|max:255',
            'title' => 'required|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:pending,approved,cancelled',
        ]);

        $booking = MeetingRoomBooking::findOrFail($id);
        $booking->update($request->all());

        return redirect()->route('meeting_room_bookings.index')->with('success', 'Cập nhật lịch đặt thành công!');
    }

    public function destroy($id)
    {
        $booking = MeetingRoomBooking::findOrFail($id);
        $booking->delete();
        return redirect()->route('meeting_room_bookings.index')->with('success', 'Đã xóa lịch đặt phòng!');
    }
}