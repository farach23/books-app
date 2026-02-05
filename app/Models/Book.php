<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'published_at',
        'isbn',
        'stock',
        'description',
        'category',
        'shelf_location',
        'loan_status',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];
}
