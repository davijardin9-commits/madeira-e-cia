<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["txtNome"];
    $valorCompra = floatval($_POST["txtValorCompra"]);
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;
    $percentualDesconto = 0;

    if ($formaPagamento == "deposito") {

        // Depósito possui 10% de desconto
        $percentualDesconto = 10;
        $desconto = $valorCompra * 0.10;

    } elseif ($formaPagamento == "boleto") {

        // Boleto possui 8% de desconto
        $percentualDesconto = 8;
        $desconto = $valorCompra * 0.08;

    } elseif ($formaPagamento == "cartaoCredito") {

        // Cartão de crédito não possui desconto
        $percentualDesconto = 0;
        $desconto = 0;

    } else {

        $mensagem = "Forma de pagamento inválida.";
    }

    if ($formaPagamento == "deposito" || 
        $formaPagamento == "boleto" || 
        $formaPagamento == "cartaoCredito") {

        $valorFinal = $valorCompra - $desconto;

        $valorCompraFormatado = number_format(
            $valorCompra,
            2,
            ",",
            "."
        );

        $descontoFormatado = number_format(
            $desconto,
            2,
            ",",
            "."
        );

        $valorFinalFormatado = number_format(
            $valorFinal,
            2,
            ",",
            "."
        );

        $mensagem = "
            <div class='resultado'>
                <h2>Compra realizada!</h2>

                <p><strong>Cliente:</strong> $nome</p>

                <p><strong>Valor da compra:</strong> 
                R$ $valorCompraFormatado</p>

                <p><strong>Desconto:</strong> 
                $percentualDesconto% 
                (R$ $descontoFormatado)</p>

                <p><strong>Valor final:</strong> 
                R$ $valorFinalFormatado</p>
            </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Madeira e Cia - Promoção</title>

    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <header>
            <h1>Madeira e Cia</h1>
            <p>Promoção de aniversário</p>
        </header>

        <main>

            <h2>Calcule seu desconto</h2>

            <form method="POST" action="">

                <label for="txtNome">
                    Nome do cliente:
                </label>

                <input
                    type="text"
                    id="txtNome"
                    name="txtNome"
                    placeholder="Digite seu nome"
                    required
                >

                <label for="txtValorCompra">
                    Valor da compra:
                </label>

                <input
                    type="number"
                    id="txtValorCompra"
                    name="txtValorCompra"
                    placeholder="Digite o valor"
                    step="0.01"
                    min="0"
                    required
                >

                <label for="cmbPag">
                    Forma de pagamento:
                </label>

                <select
                    id="cmbPag"
                    name="cmbPag"
                    required
                >

                    <option value="">
                        Selecione uma opção
                    </option>

                    <option value="deposito">
                        Depósito - 10% de desconto
                    </option>

                    <option value="boleto">
                        Boleto - 8% de desconto
                    </option>

                    <option value="cartaoCredito">
                        Cartão de crédito - sem desconto
                    </option>

                </select>

                <button type="submit">
                    Calcular desconto
                </button>

            </form>

            <?php
            if ($mensagem != "") {
                echo $mensagem;
            }
            ?>

        </main>

        <footer>
            <p>Madeira e Cia Ltda. © 2026</p>
        </footer>

    </div>

    <!--
    COMENTÁRIO REFLEXIVO

    Para desenvolver esta atividade, primeiro analisei o código
    recebido e identifiquei que os percentuais de desconto do
    depósito e do boleto estavam invertidos.

    No código original, o boleto recebia 10% de desconto, quando
    deveria receber 8%, enquanto o depósito recebia 8%, quando
    deveria receber 10%. Por isso, corrigi os cálculos utilizando
    0.08 para o boleto e 0.10 para o depósito.

    Também percebi que o código não apresentava corretamente o
    valor final da compra após a aplicação do desconto. Para
    solucionar esse problema, criei a variável $valorFinal,
    realizando a subtração do valor do desconto pelo valor da
    compra.

    Depois, utilizei a função number_format() para apresentar
    os valores monetários com duas casas decimais, facilitando
    a leitura do usuário.

    Para a interface, desenvolvi um formulário próprio utilizando
    HTML e CSS. O formulário recebe o nome do cliente, o valor
    da compra e a forma de pagamento. Os dados são enviados
    utilizando o método POST para que possam ser processados
    pelo PHP.

    Por fim, realizei testes utilizando as três formas de
    pagamento disponíveis. Dessa forma, foi possível verificar
    se cada percentual de desconto estava sendo aplicado
    corretamente e se o valor final era apresentado de acordo
    com a forma de pagamento escolhida.
    -->

</body>

</html>