<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AvCategory extends Model
{
    protected $fillable = ['name', 'description'];

    // Quan hệ 1-N: 1 Loại thiết bị có nhiều Thiết bị
    public function equipment()
    {
        return $this->hasMany(AvEquipment::class, 'category_id');
    }
}
