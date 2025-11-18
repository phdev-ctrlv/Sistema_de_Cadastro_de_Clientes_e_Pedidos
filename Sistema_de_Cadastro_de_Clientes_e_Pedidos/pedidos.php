<?php
include 'conexao.php';

// Buscar clientes para o select
$stmtClientes = $pdo->query("SELECT id, nome FROM clientes");
$clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);

// Processar formulário se enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $produto = $_POST['produto'];
    $quantidade = $_POST['quantidade'];
    $valor = $_POST['valor'];
    $data_pedido = $_POST['data_pedido'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_id, produto, quantidade, valor, data_pedido) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$cliente_id, $produto, $quantidade, $valor, $data_pedido]);
        $mensagem = "Pedido cadastrado com sucesso!";
    } catch (PDOException $e) {
        $erro = "Erro ao cadastrar pedido: " . $e->getMessage();
    }
}

// Buscar pedidos com informações do cliente
$stmtPedidos = $pdo->query("
    SELECT p.*, c.nome as cliente_nome 
    FROM pedidos p 
    INNER JOIN clientes c ON p.cliente_id = c.id 
    ORDER BY p.id DESC
");
$pedidos = $stmtPedidos->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Pedidos</title>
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
        <h1>Cadastro de Pedidos</h1>
        
        <?php if (isset($mensagem)): ?>
            <div class="alert success"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
            <div class="alert error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <section class="form-section">
            <h2>Novo Pedido</h2>
            <form id="formPedido" method="POST">
                <div class="form-group">
                    <label for="cliente_id">Cliente:</label>
                    <select id="cliente_id" name="cliente_id" required>
                        <option value="">Selecione um cliente</option>
                        <?php foreach ($clientes as $cliente): ?>
                        <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="produto">Produto:</label>
                    <input type="text" id="produto" name="produto" required>
                </div>
                
                <div class="form-group">
                    <label for="quantidade">Quantidade:</label>
                    <input type="number" id="quantidade" name="quantidade" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="valor">Valor Unitário:</label>
                    <input type="number" id="valor" name="valor" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="data_pedido">Data do Pedido:</label>
                    <input type="date" id="data_pedido" name="data_pedido" required>
                </div>
                
                <button type="submit">Cadastrar Pedido</button>
            </form>
        </section>

        <section class="list-section">
            <h2>Pedidos Cadastrados</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Valor Unit.</th>
                            <th>Valor Total</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td><?php echo $pedido['id']; ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['produto']); ?></td>
                            <td><?php echo $pedido['quantidade']; ?></td>
                            <td>R$ <?php echo number_format($pedido['valor'], 2, ',', '.'); ?></td>
                            <td>R$ <?php echo number_format($pedido['quantidade'] * $pedido['valor'], 2, ',', '.'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></td>
                            <td>
                                <span class="status <?php echo $pedido['status']; ?>">
                                    <?php echo ucfirst($pedido['status']); ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="editar_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-edit">Editar</a>
                                <a href="excluir_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este pedido?')">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Sistema de Clientes. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>