<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'tanggal_dikembalikan',
        'hari_telat',
        'denda',
        'status',
        'tanggal_pengajuan_pengembalian',
    ];

    public function getHariTelatAttribute($value)
    {
        // pakai tanggal doang, buang jam
        $deadline = Carbon::parse($this->tanggal_pengembalian)->startOfDay();

        // kalau sudah dikembalikan
        if ($this->tanggal_dikembalikan) {
            $kembali = Carbon::parse($this->tanggal_dikembalikan)->startOfDay();

            if ($kembali->greaterThan($deadline)) {
                return $deadline->diffInDays($kembali);
            }

            return 0;
        }

        // kalau masih dipinjam
        $today = now()->startOfDay();

        if ($today->greaterThan($deadline)) {
            return $deadline->diffInDays($today);
        }

        return 0;
    }
    
    public function getStatusLabelAttribute()
    {

        if ($this->status === 'ditolak') {
            return ['Ditolak', 'bg-dark'];
        }

        if ($this->status === 'dikembalikan') {
            return $this->hari_telat > 0
                ? ['Dikembalikan (Terlambat)', 'bg-warning']
                : ['Dikembalikan (Tepat Waktu)', 'bg-success'];
        }

        if ($this->status === 'terlambat') {
            return ['Terlambat', 'bg-danger'];
        }
        if ($this->status === 'pengajuan') {
            return ['Menunggu ACC', 'bg-info'];
        }

        if ($this->status === 'menunggu_dikembalikan') {
            return ['Menunggu Dikembalikan', 'bg-primary'];
        }
    }

    public function getDendaAttribute($value)
    {
        return $this->hari_telat * 5000;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(\App\Models\DetailPeminjaman::class);
    }
}
