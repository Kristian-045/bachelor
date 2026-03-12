<?php

namespace App\Models;

use App\Data\SettingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'value',
        'value_type',
        'description',
        'key',
    ];

    protected $casts=[
        'value_type' => SettingType::class,
    ];
}
