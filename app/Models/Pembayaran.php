<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Mendapatkan data tagihan yang dibayar.
     */
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    /**
     * Mendapatkan data admin yang melakukan konfirmasi pembayaran.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}