<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AvEquipment extends Model
{
    protected $fillable = ['category_id', 'code', 'name', 'status'];

    // Quan hệ N-1: Thiết bị thuộc về 1 Loại thiết bị
    public function category()
    {
        return $this->belongsTo(AvCategory::class, 'category_id');
    }
}
