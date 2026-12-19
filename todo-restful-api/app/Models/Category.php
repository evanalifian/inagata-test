<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('categories')]
class Category extends Model
{
    protected $fillable = ["name"];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
