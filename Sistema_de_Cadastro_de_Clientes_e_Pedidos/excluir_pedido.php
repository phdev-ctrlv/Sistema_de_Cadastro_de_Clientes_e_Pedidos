<?php
include 'conexao.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: admin.php?msg=Pedido excluído com sucesso');
    } catch (PDOException $e) {
        header('Location: admin.php?erro=Erro ao excluir pedido: ' . $e->getMessage());
    }
} else {
    header('Location: admin.php');
}
exit;
?>
