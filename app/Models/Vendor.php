<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class Vendor extends Model
{
    //

   protected $fillable = [
    'business_name',
    'business_address',
    'business_description',
];


    public function user()
    {
       return $this->belongsTo(User::class);
    }
}
