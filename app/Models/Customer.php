<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
      protected $table = 'customer';
    protected $primaryKey = 'cid';
    protected $fillable = [
        'cname',
        'age',
        'mail',
        'gender',
        'hobby',
        'city',
        'image',
        'pass',
        'rpass'
    ];
}
