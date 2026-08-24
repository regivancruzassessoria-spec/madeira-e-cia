<?php
$mensagem = "";
$nome = "";
$valorCompra = 0;
$desconto = 0;
$valorFinal = 0;
$formaPagamentoTexto = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $valorCompra = (float) $_POST["valorCompra"];
    $formaPagamento = $_POST["formaPagamento"];

    if ($valorCompra <= 0) {
        $mensagem = "Informe um valor de compra válido.";
    } elseif ($formaPagamento == "deposito") {

        $desconto = $valorCompra * 0.10;
        $formaPagamentoTexto = "depósito";

    } elseif ($formaPagamento == "boleto") {

        $desconto = $valorCompra * 0.08;
        $formaPagamentoTexto = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {

        $desconto = 0;
        $formaPagamentoTexto = "cartão de crédito";

    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    if ($mensagem == "") {
        $valorFinal = $valorCompra - $desconto;

        $valorCompraFormatado = number_format($valorCompra, 2, ",", ".");
        $descontoFormatado = number_format($desconto, 2, ",", ".");
        $valorFinalFormatado = number_format($valorFinal, 2, ",", ".");

        if ($desconto > 0) {
            $mensagem = "Olá, " . htmlspecialchars($nome) . "! Sua compra de R$ "
                . $valorCompraFormatado
                . " foi realizada com " . $formaPagamentoTexto
                . ". O desconto foi de R$ " . $descontoFormatado
                . " e o valor final ficou em R$ " . $valorFinalFormatado . ".";
        } else {
            $mensagem = "Olá, " . htmlspecialchars($nome) . "! Sua compra de R$ "
                . $valorCompraFormatado
                . " foi realizada com " . $formaPagamentoTexto
                . ". Não há desconto. O valor final ficou em R$ "
                . $valorFinalFormatado . ".";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Madeira & Cia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card resultado">
            <div class="cabecalho">
                <span class="icone">🪵</span>
                <h1>Madeira & Cia</h1>
                <p>Resultado da promoção</p>
            </div>

            <div class="resultado-box">
                <h2>Resultado da compra</h2>
                <p><?php echo $mensagem; ?></p>
            </div>

            <a class="voltar" href="index.html">Voltar para o formulário</a>
        </section>
    </main>
</body>
</html>

<!--
Comentário reflexivo:
Para desenvolver esta atividade, primeiro analisei o código recebido e conferi as regras
da promoção. Percebi que os percentuais de desconto do depósito e do boleto estavam
invertidos. Depois criei um formulário próprio para receber o nome do cliente, o valor
da compra e a forma de pagamento. No PHP, utilizei estruturas condicionais para verificar
a opção escolhida e definir o percentual correto. Em seguida, calculei o valor do desconto
e subtraí esse valor da compra para encontrar o valor final. Também utilizei a função
number_format para apresentar os valores com duas casas decimais e no formato utilizado
no Brasil. Por fim, testei as três formas de pagamento para conferir se os resultados
estavam de acordo com as regras da promoção.
-->
