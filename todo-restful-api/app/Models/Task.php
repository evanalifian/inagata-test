<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('tasks')]
class Task extends Model
{
    protected $fillable = ["title", "description", "status", "category_id"];

    public function categories(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
