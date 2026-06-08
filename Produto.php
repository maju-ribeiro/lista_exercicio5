<?php

class Produto {
    private string $nome;
    private float $preco;
    private int $estoque;

    // Getters
    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getEstoque() {
        return $this->estoque;
    }

    // Setters
    public function setNome(string $nome) {
        if (empty(trim($nome))) {
            echo "Erro: o nome do produto não pode ser vazio.<br>";
            return;
        }

        $this->nome = $nome;
    }

    public function setPreco(float $preco) {
        if ($preco < 0) {
            echo "Erro: o preço não pode ser negativo.<br>";
            return;
        }

        $this->preco = $preco;
    }

    public function setEstoque(int $estoque) {
        if ($estoque < 0) {
            echo "Erro: o estoque não pode ser negativo.<br>";
            return;
        }

        $this->estoque = $estoque;
    }

    // Método exibir
    public function exibir() {
        return "Produto: {$this->nome} | Preço: R$ "
            . number_format($this->preco, 2, ',', '.')
            . " | Estoque: {$this->estoque} unidades";
    }
}

?>