<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('tasks')]
class Task extends Model
{
    protected $fillable = ["title", "description", "status", "category_id"];
}
