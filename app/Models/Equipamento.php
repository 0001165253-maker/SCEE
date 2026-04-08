<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'status',
    ];

    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class);
    }
}