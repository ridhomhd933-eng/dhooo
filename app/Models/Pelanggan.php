<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function member()
{
    // Menghubungkan satu pelanggan ke satu member
    return $this->hasOne(Member::class, 'pelanggan_id');
}
}
