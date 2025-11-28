<?php
// Inclui o arquivo de conexão com o banco de dados
require '../includes/conexao.php';
// Inicia a sessão para verificar o usuário logado
session_start();

// Verifica se o ID do animal foi enviado pela URL
if (!isset($_GET['id'])) {
    // Se não tiver ID, redireciona para a página de meus pets
    header("Location: ../meuspets.php");
    exit; // Para a execução do script
}

// Pega o ID do animal da URL
$id = $_GET['id'];

try {
    // Primeiro: EXCLUI TODAS AS CONSULTAS DO PET
    // Isso é necessário por causa da chave estrangeira (relação entre tabelas)
    $sql = "DELETE FROM consulta WHERE ID_Animal = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Segundo: EXCLUI O PET
    $sql = "DELETE FROM animal WHERE ID_Animal = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    
    // Executa a exclusão do pet e verifica se foi bem sucedida
    if ($stmt->execute()) {
        // Redireciona com mensagem de sucesso
        header("Location: ../meuspets.php?msg=deleted");
        exit;
    } else {
        // Redireciona com mensagem de erro
        header("Location: ../meuspets.php?msg=error");
        exit;
    }

} catch (PDOException $e) {
    // Captura e exibe erros do banco de dados
    echo "Erro ao excluir: " . $e->getMessage();
}
?>