<?php

class Veiculo {
    private string $marca;
    private string $modelo;
    private int $ano;

    // Getters
    public function getMarca() {
        return $this->marca;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getAno() {
        return $this->ano;
    }

    // Setters
    public function setMarca(string $marca) {
        if (empty(trim($marca))) {
            echo "Erro: a marca não pode ser vazia.<br>";
            return;
        }

        $this->marca = $marca;
    }

    public function setModelo(string $modelo) {
        if (empty(trim($modelo))) {
            echo "Erro: o modelo não pode ser vazio.<br>";
            return;
        }

        $this->modelo = $modelo;
    }

    public function setAno(int $ano) {
        if ($ano < 1886) {
            echo "Erro: ano inválido.<br>";
            return;
        }

        $this->ano = $ano;
    }

    // Método exibir
    public function exibir() {
        return "Veículo: {$this->marca} {$this->modelo} | Ano: {$this->ano}";
    }
}

?>