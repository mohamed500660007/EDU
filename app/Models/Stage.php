<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = [
        'name',
        'description',
        'slug',
        'is_active',
        'order',
        
    ];

    /**
     * Get the grades associated with the stage.
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
