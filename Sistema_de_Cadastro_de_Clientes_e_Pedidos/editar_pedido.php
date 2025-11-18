<?php
include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: admin.php');
    exit;
}

// Buscar pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    header('Location: admin.php');
    exit;
}

// Buscar clientes para o select
$stmtClientes = $pdo->query("SELECT id, nome FROM clientes");
$clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $produto = $_POST['produto'];
    $quantidade = $_POST['quantidade'];
    $valor = $_POST['valor'];
    $data_pedido = $_POST['data_pedido'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE pedidos SET cliente_id = ?, produto = ?, quantidade = ?, valor = ?, data_pedido = ?, status = ? WHERE id = ?");
        $stmt->execute([$cliente_id, $produto, $quantidade, $valor, $data_pedido, $status, $id]);
        header('Location: admin.php?msg=Pedido atualizado com sucesso');
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao atualizar pedido: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="clientes.php">Clientes</a></li>
                <li><a href="pedidos.php">Pedidos</a></li>
                <li><a href="admin.php">Administração</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Editar Pedido</h1>
        
        <?php if (isset($erro)): ?>
            <div class="alert error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="cliente_id">Cliente:</label>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">Selecione um cliente</option>
                    <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>" 
                        <?php echo ($cliente['id'] == $pedido['cliente_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cliente['nome']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="produto">Produto:</label>
                <input type="text" id="produto" name="produto" value="<?php echo htmlspecialchars($pedido['produto']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" id="quantidade" name="quantidade" value="<?php echo $pedido['quantidade']; ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="valor">Valor Unitário:</label>
                <input type="number" id="valor" name="valor" value="<?php echo $pedido['valor']; ?>" step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="date" id="data_pedido" name="data_pedido" value="<?php echo $pedido['data_pedido']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="pendente" <?php echo ($pedido['status'] == 'pendente') ? 'selected' : ''; ?>>Pendente</option>
                    <option value="processando" <?php echo ($pedido['status'] == 'processando') ? 'selected' : ''; ?>>Processando</option>
                    <option value="concluido" <?php echo ($pedido['status'] == 'concluido') ? 'selected' : ''; ?>>Concluído</option>
                </select>
            </div>
            
            <button type="submit">Atualizar Pedido</button>
            <a href="admin.php" class="btn" style="background-color: #95a5a6;">Cancelar</a>
        </form>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Sistema de Clientes. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>