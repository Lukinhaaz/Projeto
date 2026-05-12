<?php

class Pagamento {
    private string $tipo;
    private string $status;

    public function __construct($tipo, $status) {
        $this->tipo = $tipo;
        $this->status = $status;
    }

    public function getTipo() {
        return $this->tipo;
    }

    public function getStatus() {
        return $this->status;
    }
}
?>