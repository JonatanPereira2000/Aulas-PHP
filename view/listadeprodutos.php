<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
</head>
<body>
    
    <h1>Lista de Produtos</h1>

    <table border="1">
        <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Preço Unitário</th>
        </tr>
        
        <?php foreach($produtos as $produto): ?>
        <tr>
            <td> <?php echo $produto->getCodigo(); ?> </td>
            <td> <?php echo $produto->getProduto(); ?> </td>
            <td> <?php echo $produto->getPrecoUnitario(); ?> </td>
        </tr>
        <?php endforeach; ?>
    </table>


</body>
</html>