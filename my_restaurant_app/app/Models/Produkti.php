<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produkti extends Model
{
    protected $table = 'produkt'; // Emri i saktë i tabelës sate
    protected $primaryKey = 'produktID'; // Çelësi primar sipas fotos
    public $timestamps = false; // Meqë nuk kemi kolonat created_at/updated_at

    protected $fillable = [
        'emer', 
        'cmimi', 
        'sasia', 
        'aktiv', 
        'pershkrim', 
        'kategoriID'
    ];
}