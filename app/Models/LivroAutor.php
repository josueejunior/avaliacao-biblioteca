<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LivroAutor extends Pivot
{
    protected $table = "livro_autor";

    protected $fillable = [
        "livro_id", 
        "autor_id",
    ];

    public $timestamps = false;  
}
