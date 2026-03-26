<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $nome = $_POST["nome"];

        $money = $_POST["money"];

        $impostorenda = $money - ($money * 0.11);
        $inss = $impostorenda - ($impostorenda * 0.08);
        $sind = $inss - ($inss * 0.02);
        echo "O seu salário bruto $nome, vale: $money. E o líquido vale: $sind";

    ?>

    
</body>
</html>