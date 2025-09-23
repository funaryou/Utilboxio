<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolKit extends Model
{
    //
    protected $fillable = [
        'user_id',
        'name',
        'description',
    ];
    public function tools()
    {
        return $this->belongsToMany(Tool::class, 'toolkit_tool', 'toolkit_id', 'tool_id');
    }
}
