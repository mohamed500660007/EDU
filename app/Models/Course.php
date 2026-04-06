<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'subject_id',
        'name',
        'slug',
        'description',
        'type',
        'price',
        'duration_days',
        'lessons_count',
        'thumbnail',
        'is_active'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class)->orderBy('order_index');
    }

    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Unit::class);
    }
}
