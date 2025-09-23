<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'thumbnail_path',
        'logo_path'
    ];
    public function toolkits()
    {
        return $this->belongsToMany(ToolKit::class);
    }
    public function likedUsers()
    {
        return $this->belongsToMany(User::class, 'liketool_user');
    }
}
