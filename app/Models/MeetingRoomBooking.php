<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingRoomBooking extends Model
{
    use HasFactory;

    protected $table = 'meeting_room_bookings';

    protected $fillable = [
        'meeting_room_id',
        'requester_name',
        'title',
        'start_time',
        'end_time',
        'status',
    ];

    // Quan hệ N-1 với phòng họp
    public function room()
    {
        return $this->belongsTo(MeetingRoom::class, 'meeting_room_id');
    }
}