<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Licitatie extends Model
{
    /** @use HasFactory<\Database\Factories\LicitatieFactory> */
    use HasFactory;

    protected $table = 'licitatii';
    protected $guarded = [];

    protected static function booted()
    {
        static::saving(function ($licitatie) {
            $valoareMaxima = (float) $licitatie->valoare_maxima;
            
            if ($valoareMaxima > 0) {
                $licitatie->procent = ($licitatie->valoare_estimata / $valoareMaxima) * 100;
                
                if ($licitatie->valoare_acceptata !== null) {
                    $licitatie->procent_acceptata = ($licitatie->valoare_acceptata / $valoareMaxima) * 100;
                } else {
                    $licitatie->procent_acceptata = null;
                }
            } else {
                $licitatie->procent = null;
                $licitatie->procent_acceptata = null;
            }
        });
    }
}
