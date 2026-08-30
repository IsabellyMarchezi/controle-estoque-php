<?php
function calcularSubtotal($quantidade, $precoUnitario) {
    return $quantidade * $precoUnitario;
}

$estoque = [
    ["nome" => "Teclado Redragon", "quantidade" => 10, "preco" => 150.00],
    ["nome" => "Mouse Logi", "quantidade" => 25, "preco" => 80.00],
    ["nome" => "Monitor LG 24'", "quantidade" => 5, "preco" => 900.00],
    ["nome" => "Headset HyperX", "quantidade" => 12, "preco" => 250.00]
];

$valorTotalEstoque = 0;

echo "<h2>--- Relatório de Controle de Estoque ---</h2>";

for ($i = 0; $i < count($estoque); $i++) {
    $produto = $estoque[$i];
    $subtotal = calcularSubtotal($produto["quantidade"], $produto["preco"]);
    $valorTotalEstoque += $subtotal;

    echo "Item: <strong>" . $produto["nome"] . "</strong> | ";
    echo "Qtd: " . $produto["quantidade"] . " | ";
    echo "Preço Un.: R$ " . number_format($produto["preco"], 2, ',', '.') . " | ";
    echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . "<br>";
}

echo "<hr>";
echo "<h3>Valor Total do Estoque: R$ " . number_format($valorTotalEstoque, 2, ',', '.') . "</h3>";
?>