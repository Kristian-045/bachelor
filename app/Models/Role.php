<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'default',
        'description',
        'group_id',
    ];

    protected $casts = [
        'default' => 'boolean',
    ];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function group(): belongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function users(): belongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user');
    }
}
