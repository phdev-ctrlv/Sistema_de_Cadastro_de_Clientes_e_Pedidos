<?php
include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: admin.php');
    exit;
}

// Buscar cliente
$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    header('Location: admin.php');
    exit;
}

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    
    try {
        $stmt = $pdo->prepare("UPDATE clientes SET nome = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $telefone, $endereco, $id]);
        header('Location: admin.php?msg=Cliente atualizado com sucesso');
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao atualizar cliente: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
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
        <h1>Editar Cliente</h1>
        
        <?php if (isset($erro)): ?>
            <div class="alert error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>">
            </div>
            
            <div class="form-group">
                <label for="endereco">Endereço:</label>
                <textarea id="endereco" name="endereco"><?php echo htmlspecialchars($cliente['endereco']); ?></textarea>
            </div>
            
            <button type="submit">Atualizar Cliente</button>
            <a href="admin.php" class="btn" style="background-color: #95a5a6;">Cancelar</a>
        </form>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Sistema de Clientes. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>