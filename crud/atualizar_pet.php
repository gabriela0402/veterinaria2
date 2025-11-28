<?php
// Inclui o arquivo de conexão com o banco de dados
require '../includes/conexao.php';
// Inicia a sessão para verificar o usuário logado
session_start();

// Verifica se o ID do animal foi enviado pelo formulário
if (!isset($_POST['ID_Animal'])) {
    die("ID do animal não enviado!"); // Para a execução se não tiver ID
}

// Pega os dados do formulário via POST
$id = $_POST['ID_Animal'];
$nome = $_POST['Nome'];
$especie = $_POST['Especie'];
$raca = $_POST['Raca'];
$sexo = $_POST['Sexo'];
$idade = $_POST['Idade'];
$peso = $_POST['Peso'];
$observacao = $_POST['Observacao'];

try {
    // Query SQL para atualizar os dados do animal
    $sql = "UPDATE animal
            SET Nome = :nome,
                Especie = :especie,
                Raca = :raca,
                Sexo = :sexo,
                Idade = :idade,
                Peso = :peso,
                Observacao = :observacao
            WHERE ID_Animal = :id";

    // Prepara a query para execução
    $stmt = $pdo->prepare($sql);

    // Associa os parâmetros da query com as variáveis
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':especie', $especie);
    $stmt->bindParam(':raca', $raca);
    $stmt->bindParam(':sexo', $sexo);
    $stmt->bindParam(':idade', $idade);
    $stmt->bindParam(':peso', $peso);
    $stmt->bindParam(':observacao', $observacao);

    // Executa a query e verifica se foi bem sucedida
    if ($stmt->execute()) {
        // Redireciona para a página de meus pets com mensagem de sucesso
        header("Location: ../meuspets.php?msg=updated");
        exit; // Importante: para a execução após redirecionar
    } else {
        // Mensagem de erro se a execução falhar
        echo "Erro ao atualizar!";
    }

} catch (PDOException $e) {
    // Captura e exibe erros do banco de dados
    echo "Erro: " . $e->getMessage();
}
?>