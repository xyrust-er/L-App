<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daya extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Menonaktifkan timestamps (created_at & updated_at) 
     */
    public $timestamps = false;

    
    public function users()
    {
        return $this->hasMany(User::class, 'id_daya');
    }
}
