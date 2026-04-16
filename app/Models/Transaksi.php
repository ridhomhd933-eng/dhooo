<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    // Baris $table dihapus karena sudah mengikuti konvensi Laravel (transaksis)
    protected $guarded = ['id'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    
    public function member() 
    {
    return $this->belongsTo(Member::class, 'member_id');
    }
}