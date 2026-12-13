<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcements';
    protected $primaryKey = 'id_announcements';
    protected $fillable = [
        'title',
        'content',
        'status'
    ];
}
