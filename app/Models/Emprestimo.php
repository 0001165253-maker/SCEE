<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipamento_id',
        'nome_requerente',
        'data_emprestimo',
        'data_devolucao',
    ];

    protected $casts = [
        'data_emprestimo' => 'datetime',
        'data_devolucao' => 'datetime',
    ];

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }
}