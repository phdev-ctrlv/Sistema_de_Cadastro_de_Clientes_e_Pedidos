<?php
include 'conexao.php';

//busca de estatísticas
$stmtClientes = $pdo->query("SELECT COUNT(*) as total FROM clientes");
$totalClientes = $stmtClientes->fetch(PDO::FETCH_ASSOC)['total'];

$stmtPedidos = $pdo->query("SELECT COUNT(*) as total FROM pedidos");
$totalPedidos = $stmtPedidos->fetch(PDO::FETCH_ASSOC)['total'];

$stmtValorTotal = $pdo->query("SELECT SUM(quantidade * valor) as total FROM pedidos");
$valorTotal = $stmtValorTotal->fetch(PDO::FETCH_ASSOC)['total'];

//buscar todos os clientes para gerenciamento
$stmtTodosClientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
$todosClientes = $stmtTodosClientes->fetchAll(PDO::FETCH_ASSOC);

//buscar todos os pedidos para gerenciamento
$stmtTodosPedidos = $pdo->query("
    SELECT p.*, c.nome as cliente_nome 
    FROM pedidos p 
    INNER JOIN clientes c ON p.cliente_id = c.id 
    ORDER BY p.id DESC
");
$todosPedidos = $stmtTodosPedidos->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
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
        <h1>Painel Administrativo</h1>

        <section class="stats">
            <div class="stat-card">
                <h3>Total de Clientes</h3>
                <p class="stat-number"><?php echo $totalClientes; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Total de Pedidos</h3>
                <p class="stat-number"><?php echo $totalPedidos; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Valor Total em Pedidos</h3>
                <p class="stat-number">R$ <?php echo number_format($valorTotal, 2, ',', '.'); ?></p>
            </div>
        </section>

        <section class="management">
            <div class="management-section">
                <h2>Gerenciar Clientes</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todosClientes as $cliente): ?>
                            <tr>
                                <td><?php echo $cliente['id']; ?></td>
                                <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefone']); ?></td>
                                <td class="actions">
                                    <a href="editar_cliente.php?id=<?php echo $cliente['id']; ?>" class="btn-edit">Editar</a>
                                    <a href="excluir_cliente.php?id=<?php echo $cliente['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este cliente?')">Excluir</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="management-section">
                <h2>Gerenciar Pedidos</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Valor Total</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todosPedidos as $pedido): ?>
                            <tr>
                                <td><?php echo $pedido['id']; ?></td>
                                <td><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                                <td><?php echo htmlspecialchars($pedido['produto']); ?></td>
                                <td><?php echo $pedido['quantidade']; ?></td>
                                <td>R$ <?php echo number_format($pedido['quantidade'] * $pedido['valor'], 2, ',', '.'); ?></td>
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
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Sistema de Clientes. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>