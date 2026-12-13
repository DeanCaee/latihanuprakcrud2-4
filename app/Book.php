<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id_book';
    protected $fillable = [
        'title',
        'author',
        'stock'
    ];
}
