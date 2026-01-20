<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Klienti extends Authenticatable
{
    use Notifiable;

    protected $table = 'klienti';
    protected $primaryKey = 'klientID';
    public $timestamps = false; // Fix: Tabela nuk ka kolona timestamps
    
    
    // Lejojmë mbushjen e kolonave saktësisht si në DB
    protected $fillable = [
        'emri', 'mbiemri', 'email', 'password', 'adresa', 'phone', 'roli'
    ];

    // I tregojmë Laravelit që kolona e password-it është me 'p' të vogël
    public function getAuthPassword()
    {
        return $this->password;
    }
}