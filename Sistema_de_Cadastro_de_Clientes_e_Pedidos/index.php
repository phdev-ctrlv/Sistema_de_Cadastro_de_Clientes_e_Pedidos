<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Clientes</title>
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
        <section class="hero">
            <h1>Bem-vindo ao Sistema de Clientes</h1>
            <p>Gerencie clientes e pedidos de forma eficiente conosco</p>
        </section>

        <section class="features">
            <div class="feature-card">
                <h3>Cadastro de Clientes</h3>
                <p>Adicione e gerencie informações dos clientes</p>
                <a href="clientes.php" class="btn">Acessar</a>
            </div>
            
            <div class="feature-card">
                <h3>Controle de Pedidos</h3>
                <p>Registre e acompanhe pedidos dos clientes</p>
                <a href="pedidos.php" class="btn">Acessar</a>
            </div>
            
            <div class="feature-card">
                <h3>Painel Administrativo</h3>
                <p>Visualize e gerencie todos os dados</p>
                <a href="admin.php" class="btn">Acessar</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Sistema de Clientes. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>