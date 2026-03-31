<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bidang;

class Pengaduan extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama',
        'judul',
        'isi',
        'foto',
        'balasan',
        'bidang_id',
        'status'
    ];
    public function bidang()
{
    return $this->belongsTo(\App\Models\Bidang::class);
}

}
