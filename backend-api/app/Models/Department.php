<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use SoftDeletes; // Enables soft delete functionality

    protected $fillable =['name', 'description'];   // Mass assignment protection. These are the only fields we can bulk-insert.

    // A Department has many Users (Employees)
    public function employees(): HasMany
    {
        return $this->hasMany(User::class, 'department_id');
    }
}
