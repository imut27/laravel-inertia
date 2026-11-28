<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model Post mewakili tabel posts dan digunakan untuk operasi data postingan.
class Post extends Model
{
    // Kolom title dan content boleh diisi secara mass assignment.
    protected $fillable = [
        'title',
        'content',
    ];
}