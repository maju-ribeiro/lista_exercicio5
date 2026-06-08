<?php

class Funcionario {
    private string $nome;
    private string $cargo;
    private float $salario;

    // Getters
    public function getNome() {
        return $this->nome;
    }

    public function getCargo() {
        return $this->cargo;
    }

    public function getSalario() {
        return $this->salario;
    }

    // Setters
    public function setNome(string $nome) {
        if (empty(trim($nome))) {
            echo "Erro: o nome não pode ser vazio.<br>";
            return;
        }

        $this->nome = $nome;
    }

    public function setCargo(string $cargo) {
        if (empty(trim($cargo))) {
            echo "Erro: o cargo não pode ser vazio.<br>";
            return;
        }

        $this->cargo = $cargo;
    }

    public function setSalario(float $salario) {
        if ($salario < 0) {
            echo "Erro: o salário não pode ser negativo.<br>";
            return;
        }

        $this->salario = $salario;
    }

    // Método exibir
    public function exibir() {
        return "Funcionário: {$this->nome} | Cargo: {$this->cargo} | Salário: R$ "
            . number_format($this->salario, 2, ',', '.');
    }
}

?>