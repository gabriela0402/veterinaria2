<?php
// Inicia a sessão para permitir uso de variáveis de sessão
session_start();

// Inclui o arquivo de conexão com o banco
require_once __DIR__ . '/../includes/conexao.php';

// Verifica se todos os campos obrigatórios foram enviados pelo formulário
if (!isset($_POST['nome'], $_POST['telefone'], $_POST['cpf'], $_POST['email'], $_POST['senha'])) {
    $_SESSION['erro'] = "Todos os campos são obrigatórios.";
    header("Location: ../cadastro.php");
    exit;
}

// Recebe os valores enviados pelo formulário
$nome = trim($_POST['nome']);
$telefone = trim($_POST['telefone']);
$cpf = trim($_POST['cpf']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];

// Remove caracteres não numéricos para validação
$cpf_limpo = preg_replace('/[^0-9]/', '', $cpf);
$telefone_limpo = preg_replace('/[^0-9]/', '', $telefone);

// Validação de campos vazios
if (empty($nome) || empty($telefone) || empty($cpf) || empty($email) || empty($senha)) {
    $_SESSION['erro'] = "Todos os campos são obrigatórios.";
    header("Location: ../cadastro.php");
    exit;
}

// Validação do tamanho do nome
if (strlen($nome) > 80) {
    $_SESSION['erro'] = "O nome deve ter no máximo 80 caracteres.";
    header("Location: ../cadastro.php");
    exit;
}

// Validação do email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erro'] = "Por favor, insira um email válido.";
    header("Location: ../cadastro.php");
    exit;
}

// Validação do tamanho do email
if (strlen($email) > 100) {
    $_SESSION['erro'] = "O email deve ter no máximo 100 caracteres.";
    header("Location: ../cadastro.php");
    exit;
}

// Validação do CPF (exatamente 11 dígitos)
if (strlen($cpf_limpo) !== 11) {
    $_SESSION['erro'] = "CPF inválido. Deve conter exatamente 11 dígitos.";
    header("Location: ../cadastro.php");
    exit;
}

// Validação do telefone (exatamente 11 dígitos)
if (strlen($telefone_limpo) !== 11) {
    $_SESSION['erro'] = "Telefone inválido. Deve conter exatamente 11 dígitos (com DDD).";
    header("Location: ../cadastro.php");
    exit;
}

// Validação da senha (mínimo 6 caracteres)
if (strlen($senha) < 6) {
    $_SESSION['erro'] = "A senha deve ter pelo menos 6 caracteres.";
    header("Location: ../cadastro.php");
    exit;
}

// Verifica se o email já está cadastrado
$sql_verifica_email = "SELECT ID_usuario FROM usuario WHERE Email = :email";
$stmt_email = $pdo->prepare($sql_verifica_email);
$stmt_email->bindParam(':email', $email);
$stmt_email->execute();

if ($stmt_email->rowCount() > 0) {
    $_SESSION['erro'] = "Este email já está cadastrado. Por favor, use outro email ou faça login.";
    header("Location: ../cadastro.php");
    exit;
}

// Verifica se o CPF já está cadastrado
$sql_verifica_cpf = "SELECT ID_usuario FROM usuario WHERE CPF = :cpf";
$stmt_cpf = $pdo->prepare($sql_verifica_cpf);
$stmt_cpf->bindParam(':cpf', $cpf);
$stmt_cpf->execute();

if ($stmt_cpf->rowCount() > 0) {
    $_SESSION['erro'] = "Este CPF já está cadastrado no sistema.";
    header("Location: ../cadastro.php");
    exit;
}

// Verifica se o telefone já está cadastrado
$sql_verifica_telefone = "SELECT ID_usuario FROM usuario WHERE Telefone = :telefone";
$stmt_telefone = $pdo->prepare($sql_verifica_telefone);
$stmt_telefone->bindParam(':telefone', $telefone);
$stmt_telefone->execute();

if ($stmt_telefone->rowCount() > 0) {
    $_SESSION['erro'] = "Este telefone já está cadastrado no sistema.";
    header("Location: ../cadastro.php");
    exit;
}

// Criptografa a senha usando algoritmo seguro
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// SQL para inserir um novo usuário no banco
$sql = "INSERT INTO usuario (Nome, Telefone, CPF, Email, Senha)
        VALUES (:nome, :telefone, :cpf, :email, :senha)";

// Prepara a query para evitar SQL Injection
$stmt = $pdo->prepare($sql);

// Faz a ligação dos parâmetros com os valores recebidos
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':telefone', $telefone);
$stmt->bindParam(':cpf', $cpf);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':senha', $senhaHash);

// Executa o comando SQL
if ($stmt->execute()) {

    // Pega o ID do usuário recém-inserido (auto increment)
    $idInserido = $pdo->lastInsertId();

    // Gera um novo ID de sessão para evitar sequestro de sessão
    session_regenerate_id(true);

    // Salva dados principais do usuário na sessão
    $_SESSION['usuario_id'] = $idInserido;
    $_SESSION['usuario_nome'] = $nome;
    $_SESSION['usuario_email'] = $email;

    // Limpa qualquer erro da sessão em caso de sucesso
    unset($_SESSION['erro']);

    // Redireciona para a página de sucesso
    header("Location: ../cadastro_sucesso.php");
    exit;
} else {
    // Caso o INSERT falhe
    $_SESSION['erro'] = "Erro ao cadastrar usuário. Tente novamente.";
    header("Location: ../cadastro.php");
    exit;
}
?>