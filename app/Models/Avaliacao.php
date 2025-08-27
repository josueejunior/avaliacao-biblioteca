<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    use HasFactory;

    
    protected $table = 'avaliacoes';

    protected $fillable = [
        'usuario_id',
        'livro_id',
        'nota',
        'descricao',
    ];
 
    public function livro()
    {
        return $this->belongsTo(Livro::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}