<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id', 
        'level', 
        'status', 
        'tanggal_daftar', 
        'masa_berlaku'
    ];

    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
}

}
