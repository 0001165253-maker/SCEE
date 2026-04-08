<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipamento;
use App\Models\Emprestimo;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar Usuários
        User::create([
            'name' => 'Administrador',
            'login' => 'admin',
            'password' => '123',
        ]);

        User::create([
            'name' => 'Professor',
            'login' => 'prof',
            'password' => 'qwer',
        ]);

        // Criar Equipamentos Disponíveis
        $equip1 = Equipamento::create([
            'nome' => 'Notebook A1',
            'descricao' => 'Kit Básico - Intel i5, 8GB RAM',
            'status' => 'Disponível',
        ]);

        $equip2 = Equipamento::create([
            'nome' => 'Projetor B2',
            'descricao' => 'Conexão HDMI, 3000 lumens',
            'status' => 'Disponível',
        ]);

        $equip3 = Equipamento::create([
            'nome' => 'Kit Arduino Uno',
            'descricao' => 'Kit Eletrônico - Didático',
            'status' => 'Disponível',
        ]);

        // Criar Equipamentos Emprestados
        $equip4 = Equipamento::create([
            'nome' => 'Projetor B1',
            'descricao' => 'Kit Eletrônico - Sala de aula',
            'status' => 'Emprestado',
        ]);

        $equip5 = Equipamento::create([
            'nome' => 'Projetor B2',
            'descricao' => 'Conexão HDMI',
            'status' => 'Emprestado',
        ]);

        // Criar Empréstimos
        Emprestimo::create([
            'equipamento_id' => $equip4->id,
            'nome_requerente' => 'Aluno Teste',
            'data_emprestimo' => now()->subDays(2),
            'data_devolucao' => null,
        ]);

        Emprestimo::create([
            'equipamento_id' => $equip5->id,
            'nome_requerente' => 'Aluno Teste 2',
            'data_emprestimo' => now()->subDays(1),
            'data_devolucao' => null,
        ]);
    }
}