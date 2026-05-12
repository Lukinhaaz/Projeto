<?php

require_once "Cliente.php";
require_once "ItemPedido.php";
require_once "Pagamento.php";
require_once "Entrega.php";

class Pedido {
    private int $idPedido;
    private float $valorTotal = 0;

    private array $itens = [];

    private Cliente $cliente;
    private Pagamento $pagamento;
    private Entrega $entrega;

    public function __construct(
        $idPedido,
        Cliente $cliente,
        Pagamento $pagamento,
        Entrega $entrega
    ) {
        $this->idPedido = $idPedido;
        $this->cliente = $cliente;
        $this->pagamento = $pagamento;
        $this->entrega = $entrega;
    }

    public function adicionarItem(ItemPedido $item) {
        $this->itens[] = $item;
        $this->valorTotal += $item->getSubtotal();
    }

    public function mostrarPedido() {

        echo "<h2>Pedido #{$this->idPedido}</h2>";

        echo "<strong>Cliente:</strong> "
            . $this->cliente->getNome() . "<br>";

        echo "<strong>Endereço:</strong> "
            . $this->cliente->getEndereco() . "<br><br>";

        echo "<h3>Itens:</h3>";

        foreach($this->itens as $item) {

            echo $item->getProduto()->getNome()
                . " - QTD: "
                . $item->getQuantidade()
                . " - R$ "
                . $item->getSubtotal()
                . "<br>";
        }

        echo "<br><strong>Total:</strong> R$ {$this->valorTotal}<br>";

        echo "<strong>Pagamento:</strong> "
            . $this->pagamento->getTipo()
            . " (" . $this->pagamento->getStatus() . ")<br>";

        echo "<strong>Entrega:</strong> "
            . $this->entrega->getStatus();
    }
}
?>