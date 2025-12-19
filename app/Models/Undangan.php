<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Undangan extends Model
{
    protected $fillable = [
        'user_id',
        'template_id',
        'judul_acara',
        'deskripsi_acara',
        'tanggal_acara',
        'waktu_mulai',
        'waktu_selesai',
        'tempat',
        'agenda',
        'konten_undangan',
        'status',
        'tanggal_kirim'
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
        'tanggal_kirim' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function dosens()
    {
        return $this->belongsToMany(Dosen::class, 'undangan_dosen')
                    ->withPivot([
                        'status_kirim',
                        'metode_kirim', 
                        'waktu_kirim',
                        'error_message'
                    ])
                    ->withTimestamps();
    }
}