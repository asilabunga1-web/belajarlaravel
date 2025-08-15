<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    protected $table ='customers';

    protected $fillable = [
        'name',
        'address',
        'province',
        'city',
        'phone',
        'email',
    ];
    public function customers()
    {
        return $this->hasMany(Customers::class, 'customers_id', 'id');
    }
}
