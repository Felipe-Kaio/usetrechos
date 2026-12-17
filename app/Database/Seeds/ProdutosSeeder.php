<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdutosSeeder extends Seeder
{
    public function run(): void
    {
        $count = $this->db->table('produtos')->countAllResults();
        if ($count > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $this->db->table('produtos')->insertBatch([
            [
                'nome'       => 'Camiseta Favela Trechos',
                'descricao'  => 'Modelagem streetwear oversized em algodão premium 100%, estampa exclusiva Usetrechos com acabamento de alta durabilidade.',
                'preco'      => 119.90,
                'imagem'     => 'camisa_favela.jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome'       => 'Moletom Trechos Minimal',
                'descricao'  => 'Moletom flanelado pesado com capuz estruturado, caimento urbano e estética minimalista para os dias frios.',
                'preco'      => 229.90,
                'imagem'     => 'moletom_trechos.jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome'       => 'Camiseta Ronin Trechos',
                'descricao'  => 'Peça da cápsula Ronin em malha encorpada, gola reforçada e arte urbana autoral da Usetrechos.',
                'preco'      => 129.90,
                'imagem'     => 'ronin_trechos.jpeg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
