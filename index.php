<?php
echo "Just Monika.";
$venda = [
    "produto" => "Tênis Nike Air",
    "preco" => 299.90,
    "qtd" => 2,
    "desconto" => 20.00
];

// --- 2. PROCESSAMENTO ---
$totalBruto = $venda["preco"] * $venda["qtd"];
$totalPagar = $totalBruto - $venda["desconto"];

// --- 3. FORMATAÇÃO ---
$totalFormatado = number_format($totalPagar, 2, ',', '.');
?>

<!-- HTML COM BOOTSTRAP -->
 <!DOCTYPE html>
 <html lang="pt-br">
 <head>
    <meta charset="UTF-8">
    <title>Caixa da Loja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="bg-dark text-light">
        <div class="container mt-5">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h4><?php echo $venda["produto"]; ?></h4>
                    <hr>
                    <p>Qtd: <?php echo $venda["qtd"]; ?></p>
                        <h2>Total: R$ <?php echo $totalFormatado; ?></h2>
                </div>
            </div>
        </div>

    </body>
    </html>