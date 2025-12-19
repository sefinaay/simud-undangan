<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'email',
        'no_hp',
        'departemen',
        'prodi',
        'gelar_depan',
        'gelar_belakang',
        'status'
    ];

    // Accessor untuk nama lengkap dengan gelar
    public function getNamaLengkapAttribute()
    {
        $nama = $this->gelar_depan ? $this->gelar_depan . ' ' : '';
        $nama .= $this->nama;
        $nama .= $this->gelar_belakang ? ', ' . $this->gelar_belakang : '';
        return $nama;
    }

    // Relationships
     public function undangans()
    {
        return $this->belongsToMany(Undangan::class, 'undangan_dosen')
                    ->withPivot([
                        'status_kirim',
                        'metode_kirim',
                        'waktu_kirim',
                        'error_message'
                    ])
                    ->withTimestamps();
    }

}