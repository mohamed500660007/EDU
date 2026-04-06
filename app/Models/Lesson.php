<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'unit_id',
        'title',
        'description',
        'video_url',
        'video_duration',
        'pdf_file',
        'notes',
        'order_index',
        'is_free',
        'is_active'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
