<?php

class Livro {
    private string $titulo;
    private string $autor;
    private float $preco;

    // Getters
    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getPreco() {
        return $this->preco;
    }

    // Setters
    public function setTitulo(string $titulo) {
        if (empty(trim($titulo))) {
            echo "Erro: o título não pode ser vazio.<br>";
            return;
        }

        $this->titulo = $titulo;
    }

    public function setAutor(string $autor) {
        if (empty(trim($autor))) {
            echo "Erro: o autor não pode ser vazio.<br>";
            return;
        }

        $this->autor = $autor;
    }

    public function setPreco(float $preco) {
        if ($preco < 0) {
            echo "Erro: o preço não pode ser negativo.<br>";
            return;
        }

        $this->preco = $preco;
    }

    // Método exibir
    public function exibir() {
        return "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ "
            . number_format($this->preco, 2, ',', '.');
    }
}

?>