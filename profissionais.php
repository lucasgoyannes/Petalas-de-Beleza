<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : null;

// Conectar ao banco de dados
include('config/conexao.php');

// Consulta para obter os profissionais e suas descrições
$sql_profissionais = "SELECT nome, especialidade, imagem FROM profissionais";
$stmt_profissionais = $pdo->query($sql_profissionais);
$profissionais = $stmt_profissionais->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Profissionais</title>
    <link href="assets/css/profissionais.css" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <img src="assets/img/logo/petalaBeleza.png" alt="Logo Empresa" width="125" class="logo">
        <h1>
            <div class="titulo">Pétalas de Beleza</div>
        </h1>
    </header>

    <nav>
        <ul class="menu">
            <li><a href="index.php">Home</a></li>
            <div class="subtitulo">Conheça nossa equipe!</div>
            <ul class="menu-right">
                <?php if ($isLoggedIn): ?>
                    <li class="bem-vindo"><span>Olá, <?php echo htmlspecialchars($userName); ?></span></li>
                    <li><a href="logout.php">Sair</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="cadastro.php">Cadastre-se</a></li>
                <?php endif; ?>
            </ul>
        </ul>
    </nav>

    <main>
        <p class="descricao1">
            Conheça a equipe talentosa do <strong>Pétalas de Beleza</strong>, composta por especialistas apaixonados por beleza e bem-estar. Cada membro é dedicado a oferecer serviços excepcionais, combinando criatividade, técnica e um toque de magia para realçar sua beleza única. Estamos aqui para tornar sua experiência no salão inesquecível, com profissionais comprometidos em superar suas expectativas. Confie em nossa equipe para cuidar de você e proporcionar resultados incríveis.
        </p>
        <div class="equipe">
            <?php
            // Exibir os profissionais dinamicamente
            foreach ($profissionais as $profissional) {
                echo '<div class="imagem-trabalhador" onclick="girarImagem(this)">
                        <img src=' . htmlspecialchars($profissional['imagem']) . ' alt="' . htmlspecialchars($profissional['nome']) . '">
                        <div class="descricao-trabalhador">
                            <p>' . htmlspecialchars($profissional['nome']) . ' - ' . htmlspecialchars($profissional['especialidade']) . '</p>
                        </div>
                      </div>';
            }
            ?>
        </div>
    </main>

    <footer>
        <div class="footer-info">
            <p>2024© instituto Pétalas de Beleza - Todos os direitos reservados</p>
            <p>Endereço: Rua XXXX N° XXX CNPJ XX.XXX.XXX/XXXX-XX Inscrição estadual XXXXXXXX</p>
            <p>CEP: XXXXX-XXX, Brasil</p>
        </div>
        <div class="pagamento-container">
            <p>Formas de pagamento aceitas: </p>
            <img src="assets/img/logo/PagamentosCabelo.png" alt="Formas Pagamento" width="300">
        </div>
    </footer>
    <script src="assets/js/profissionais.js"></script>
</body>

</html>

<?php
$pdo = null; // Fechar a conexão com o banco de dados
?>
