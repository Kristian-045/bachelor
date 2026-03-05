<?php

namespace App\Models;

use App\Data\SettingType;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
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
