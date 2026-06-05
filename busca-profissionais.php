<?php
include('config/conexao.php');

function getProfissionaisPorCategoria($categoriaId) {
    global $pdo;
    $sql = "
        SELECT p.id, p.nome
        FROM profissionais p
        JOIN profissionais_categorias pc ON p.id = pc.id_profissional
        WHERE pc.id_categoria = :categoriaId
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':categoriaId', $categoriaId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (isset($_POST['servico'])) {
    $categoriaId = $_POST['servico'];
    $profissionais = getProfissionaisPorCategoria($categoriaId);
    
    foreach ($profissionais as $profissional) {
        echo "<option value='{$profissional['id']}'>{$profissional['nome']}</option>";
    }
}