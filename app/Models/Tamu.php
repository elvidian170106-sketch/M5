<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

    //kolom yang bisa di isi
    protected $fillable = ['NamaTamu', 'NomorKamar', 'TanggalCheckin','TanggalCheckout', 'StatusPembayaran'];
}
