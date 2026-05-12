<?php

require_once "Produto.php";

class ItemPedido {
    private int $quantidade;
    private float $subtotal;
    private Produto $produto;

    public function __construct($quantidade, Produto $produto) {
        $this->quantidade = $quantidade;
        $this->produto = $produto;
        $this->subtotal = $quantidade * $produto->getPreco();
    }

    public function getSubtotal() {
        return $this->subtotal;
    }

    public function getProduto() {
        return $this->produto;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }
}
?>