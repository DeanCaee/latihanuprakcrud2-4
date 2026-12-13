<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'id_member';
    protected $fillable = [
        'name',
        'email',
        'phone'
    ];
}
