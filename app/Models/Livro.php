<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Livro extends Model
{
    use HasFactory;

    protected $fillable = [
        'editora_id',
        'titulo',
        'data_publicacao',
        'sinopse',
    ];

    public function editora()
    {
        return $this->belongsTo(Editora::class);
    }

    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'livro_autor');
    }
 
    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }
 
}