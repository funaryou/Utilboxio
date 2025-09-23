<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    //
    protected $fillable = [
        'owner_id',
        'name',
        'description',
        'thumbnail_path',
        'logo_path',
        'url',
        'is_public',
    ];
    public function toolkits()
    {
        return $this->belongsToMany(ToolKit::class, 'toolkit_tool', 'tool_id', 'toolkit_id');
    }
    public function likedUsers()
    {
        return $this->belongsToMany(User::class, 'liketool_user');
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
