<?php
// Inclui o arquivo de conexão com o banco de dados
require_once '../includes/conexao.php';
// Inicia a sessão para verificar o usuário logado
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    // Se não estiver logado, redireciona para a página inicial
    header('Location: ../index.php');
    exit; // Para a execução do script
}

// Verifica se todos os campos obrigatórios foram enviados pelo formulário
if (isset($_POST['ID_Animal'], $_POST['procedimento'], $_POST['data'], $_POST['horario'])) {
    // Pega os dados do formulário
    $idAnimal = $_POST['ID_Animal'];
    $procedimento = $_POST['procedimento'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    // Observação é opcional, usa valor vazio se não existir
    $observacao = $_POST['observacao'] ?? '';

    try {
        // Query para inserir a consulta no banco de dados
        // Status é definido como 'Pendente' por padrão
        $sql = "INSERT INTO Consulta (ID_Animal, Procedimento, Data_consulta, Horario, Observacao, Status)
                VALUES (:animal, :proc, :data, :hora, :obs, 'Pendente')";
        
        // Prepara e executa a query com os parâmetros
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':animal' => $idAnimal,
            ':proc'   => $procedimento,
            ':data'   => $data,
            ':hora'   => $horario,
            ':obs'    => $observacao
        ]);

        // Redireciona para a página de consulta com mensagem de sucesso
        header('Location: ../consulta.php?msg=Consulta marcada com sucesso!');
        exit; // Importante: para a execução após redirecionar

    } catch (PDOException $e) {
        // Exibe mensagem de erro se houver problema com o banco de dados
        echo "<p style='color:red; text-align:center;'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    // Mensagem de erro se campos obrigatórios não foram preenchidos
    echo "<p style='color:red; text-align:center;'>Campos obrigatórios não preenchidos.</p>";
}
?>