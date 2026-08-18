<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenances';

    protected $fillable = [
        'av_equipment_id',
        'issue_description',
        'maintenance_date',
        'cost',
        'status',
    ];

    // Quan hệ N-1 với thiết bị AV
    public function equipment()
    {
        return $this->belongsTo(AvEquipment::class, 'av_equipment_id');
    }
}