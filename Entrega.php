<?php

class Entrega {
    private int $id;
    private string $endereco;
    private string $status;

    public function __construct($id, $endereco, $status) {
        $this->id = $id;
        $this->endereco = $endereco;
        $this->status = $status;
    }

    public function getEndereco() {
        return $this->endereco;
    }

    public function getStatus() {
        return $this->status;
    }
}
?>