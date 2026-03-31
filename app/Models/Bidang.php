<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pengaduan;

class Bidang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama'
    ];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }
}