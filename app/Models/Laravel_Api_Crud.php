<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laravel_Api_Crud extends Model
{
    use HasFactory;
    protected $table = 'database_laravel_api_crud';
    protected $primaryKey = 'sid';
    protected $fillable = [
        'sname',
        'contact',
        'mail',
        'gender',
        'hobby',
        'city',
        'pass'
    ];
}
