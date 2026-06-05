<?php
session_start();
include('config/conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recebe os dados do formulário
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $servico_id = $_POST['servico'];
    $profissional_id = $_POST['profissional'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    // Recuperar o nome do serviço com base no ID
    $sql_servico = "SELECT nome FROM servicos WHERE id = :id";
    $stmt_servico = $pdo->prepare($sql_servico);
    $stmt_servico->bindParam(':id', $servico_id);
    $stmt_servico->execute();
    $servico = $stmt_servico->fetch(PDO::FETCH_ASSOC);
    $servico_nome = $servico['nome'];

    // Recuperar o nome do profissional com base no ID
    $sql_profissional = "SELECT nome FROM profissionais WHERE id = :id";
    $stmt_profissional = $pdo->prepare($sql_profissional);
    $stmt_profissional->bindParam(':id', $profissional_id);
    $stmt_profissional->execute();
    $profissional = $stmt_profissional->fetch(PDO::FETCH_ASSOC);
    $profissional_nome = $profissional['nome'];

    // Inserir o agendamento com o nome do serviço e do profissional
    $sql = "INSERT INTO agendamentos (email, telefone, servico, profissional, data, hora) 
            VALUES (:email, :telefone, :servico, :profissional, :data, :hora)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':servico', $servico_nome); // Aqui armazenamos o nome do serviço
    $stmt->bindParam(':profissional', $profissional_nome); // Aqui armazenamos o nome do profissional
    $stmt->bindParam(':data', $data);
    $stmt->bindParam(':hora', $hora);

    if ($stmt->execute()) {
        // Redireciona para a página de pagamento
        header('Location: pagamento.php');
        exit();
    } else {
        echo "Erro ao agendar o serviço. Tente novamente.";
    }
} else {
    // Se a requisição não for POST, redireciona de volta para a página de agendamento
    header('Location: agendamento.php');
    exit();
}

$pdo = null;
?>
