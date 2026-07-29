<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Designation extends Model
{
    use SoftDeletes; // Enables soft delete functionality

    protected $fillable = ['name']; // Mass assignment protection. This is the only field we can bulk-insert.

    public function employees(): HasMany
    {
        return $this->hasMany(User::class, 'designation_id');
    }
}
