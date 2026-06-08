<?php

class Aluno {
    private string $nome;
    private string $matricula;
    private float $nota;

    // Getters
    public function getNome() {
        return $this->nome;
    }

    public function getMatricula() {
        return $this->matricula;
    }

    public function getNota() {
        return $this->nota;
    }

    // Setters
    public function setNome(string $nome) {
        if (empty(trim($nome))) {
            echo "Erro: o nome não pode ser vazio.<br>";
            return;
        }

        $this->nome = $nome;
    }

    public function setMatricula(string $matricula) {
        if (empty(trim($matricula))) {
            echo "Erro: a matrícula não pode ser vazia.<br>";
            return;
        }

        $this->matricula = $matricula;
    }

    public function setNota(float $nota) {
        if ($nota < 0 || $nota > 10) {
            echo "Erro: a nota deve estar entre 0 e 10.<br>";
            return;
        }

        $this->nota = $nota;
    }

    // Método exibir
    public function exibir() {
        return "Aluno: {$this->nome} | Matrícula: {$this->matricula} | Nota: {$this->nota}";
    }
}

?> 