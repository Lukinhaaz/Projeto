<?php

require_once "Cliente.php";
require_once "Produto.php";
require_once "ItemPedido.php";
require_once "Pagamento.php";
require_once "Entrega.php";
require_once "Pedido.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Hamburgueria</title>

</head>

<body>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $nome = $_POST['nome'] ?? "";
    $endereco = $_POST['endereco'] ?? "";
    $telefone = $_POST['telefone'] ?? "";

    $lanche = $_POST['lanche'] ?? "";
    $quantidade = $_POST['quantidade'] ?? 1;

    $tipoPagamento = $_POST['pagamento'] ?? "";




    $cliente = new Cliente(
        $nome,
        $endereco,
        $telefone
    );



    
    if ($lanche == "xburger") {

        $produto = new Produto(
            "X-Burger",
            20.00,
            "Hambúrguer tradicional"
        );

    } else if ($lanche == "xbacon") {

        $produto = new Produto(
            "X-Bacon",
            28.50,
            "Hambúrguer com bacon"
        );

    } else {

        $produto = new Produto(
            "X-Salada",
            24.00,
            "Hambúrguer com salada"
        );
    }



    $item = new ItemPedido(
        $quantidade,
        $produto
    );



 
    $pagamento = new Pagamento(
        $tipoPagamento,
        "Pago"
    );



  
    $entrega = new Entrega(
        1,
        $endereco,
        "Em preparo"
    );



    
    $pedido = new Pedido(
        rand(1000,9999),
        $cliente,
        $pagamento,
        $entrega
    );



  
    $pedido->adicionarItem($item);

?>

    <h1>Pedido Realizado</h1>

    <hr>

    <h2>Cliente</h2>

    <p>
        <strong>Nome:</strong>
        <?php echo $cliente->getNome(); ?>
    </p>

    <p>
        <strong>Endereço:</strong>
        <?php echo $cliente->getEndereco(); ?>
    </p>

    <p>
        <strong>Telefone:</strong>
        <?php echo $cliente->getTelefone(); ?>
    </p>

    <hr>

    <h2>Pedido</h2>

    <p>
        <strong>Produto:</strong>
        <?php echo $produto->getNome(); ?>
    </p>

    <p>
        <strong>Quantidade:</strong>
        <?php echo $quantidade; ?>
    </p>

    <p>
        <strong>Valor Total:</strong>
        R$ <?php echo $item->getSubtotal(); ?>
    </p>

    <hr>

    <h2>Pagamento</h2>

    <p>
        <strong>Tipo:</strong>
        <?php echo $pagamento->getTipo(); ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?php echo $pagamento->getStatus(); ?>
    </p>

    <hr>

    <h2>Entrega</h2>

    <p>
        <strong>Endereço:</strong>
        <?php echo $entrega->getEndereco(); ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?php echo $entrega->getStatus(); ?>
    </p>

<?php

} else {

?>

    <h1>Hamburgueria</h1>

    <h2>Fazer Pedido</h2>

    <form action="Index.php" method="POST">

        <label>Nome:</label>
        <br>
        <input type="text" name="nome" required>
        <br><br>

        <label>Endereço:</label>
        <br>
        <input type="text" name="endereco" required>
        <br><br>

        <label>Telefone:</label>
        <br>
        <input type="text" name="telefone" required>
        <br><br>

        <label>Lanche:</label>
        <br>

        <select name="lanche" required>

            <option value="xburger">
                X-Burger
            </option>

            <option value="xbacon">
                X-Bacon
            </option>

            <option value="xsalada">
                X-Salada
            </option>

        </select>

        <br><br>

        <label>Quantidade:</label>
        <br>
        <input type="number" name="quantidade" min="1" required>
        <br><br>

        <label>Forma de Pagamento:</label>
        <br>

        <select name="pagamento" required>

            <option value="Pix">
                Pix
            </option>

            <option value="Cartão">
                Cartão
            </option>

            <option value="Dinheiro">
                Dinheiro
            </option>

        </select>

        <br><br>

        <button type="submit">
            Fazer Pedido
        </button>

    </form>

<?php

}

?>

</body>

</html>