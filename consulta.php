<?php
// Inclui o cabeçalho específico para clientes
include 'includes/header_cliente.php';
// Inicia a sessão para verificar o login
session_start();

// Verifica se o usuário está logado (se existe ID e email na sessão)
if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_email'])) {
    // Se não estiver logado, redireciona para a página de login
    header('Location: index.php');
    exit; // Para a execução do script
}

// Usuário está logado. Pode usar $_SESSION['usuario_nome'] etc. se necessário
?>

<body>
    <main>
        <div class="container_consulta">
            <h1>Marque a Consulta do seu Pet</h1>
            <form action="crud/inserir_consulta.php" method="POST">

                <!-- Escolha do Pet (Carrega os pets cadastrados do usuário) -->
                <div class="mb-3">
                    <?php 
                    // Inclui a conexão com o banco de dados
                    include 'includes/conexao.php';
                    // Pega o ID do usuário logado da sessão
                    $usuario_id = $_SESSION['usuario_id'];

                    // Busca todos os pets do usuário logado
                    $sqlPets = "SELECT * FROM animal WHERE idDono_animal = :id";
                    $stmtPets = $pdo->prepare($sqlPets);
                    $stmtPets->execute([':id' => $usuario_id]);
                    $pets = $stmtPets->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <div class="mb-3">
                        <select class="form-control" id="petSelect" name="ID_Animal" required>
                            <option value="" disabled selected>Selecione o Pet</option>

                            <?php foreach ($pets as $p): ?>
                                <!-- Cada opção tem atributos data-* com as informações do pet -->
                                <option 
                                    value="<?= $p['ID_Animal'] ?>"
                                    data-especie="<?= $p['Especie'] ?>"
                                    data-raca="<?= $p['Raca'] ?>"
                                    data-idade="<?= $p['Idade'] ?>"
                                    data-peso="<?= $p['Peso'] ?>"
                                    data-sexo="<?= $p['Sexo'] ?>"
                                >
                                    <?= htmlspecialchars($p['Nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Espécie (campo desabilitado, preenchido automaticamente) -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="especie" placeholder="Espécie" disabled>
                </div>

                <!-- Raça (campo desabilitado, preenchido automaticamente) -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="raca" placeholder="Raça" disabled>
                </div>

                <!-- Idade (campo desabilitado, preenchido automaticamente) -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="idade" placeholder="Idade" disabled>
                </div>

                <!-- Peso (campo desabilitado, preenchido automaticamente) -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="peso" placeholder="Peso" disabled>
                </div>

                <!-- Sexo (campo desabilitado, preenchido automaticamente) -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="sexo" placeholder="Sexo" disabled>
                </div>

                <!-- Procedimento (campo obrigatório) -->
                <div class="mb-3">
                    <select class="form-control" name="procedimento" required>
                        <option value="" disabled selected>Selecione o procedimento</option>
                        <option value="Vacinação">Vacinação</option>
                        <option value="Consulta geral">Consulta geral</option>
                        <option value="Tosse ou resfriado">Tosse ou resfriado</option>
                        <option value="Retorno">Retorno</option>
                        <option value="Banho">Banho e Tosa</option>
                        <option value="Exame">Exame</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>

                <!-- Data da consulta (campo obrigatório) -->
                <div class="mb-3">
                    <input type="date" class="form-control" name="data" required>
                </div>

                <!-- Horário da consulta (campo obrigatório) -->
                <div class="mb-3">
                    <select class="form-control" name="horario" required>
                        <option value="" disabled selected>Selecione o horário</option>
                        <option value="09:00">09:00</option>
                        <option value="10:00">10:00</option>
                        <option value="11:00">11:00</option>
                        <option value="13:00">12:00</option>
                        <option value="14:00">14:00</option>
                        <option value="15:00">15:00</option>
                        <option value="16:00">16:00</option>
                        <option value="17:00">17:00</option>
                        <option value="18:00">18:00</option>
                    </select>
                </div>

                <!-- Observação (campo opcional) -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="observacao"
                        placeholder="Observação (campo não obrigatório)">
                </div>

                <!-- Botões de ação -->
                <button type="submit" class="btn btn-primary">Cadastrar</button>
                <a href="dashboard_cliente.php" type="button" class="btn btn-warning">Voltar</a>
            </form>
        </div>
    </main>

    <!-- JavaScript para preencher automaticamente os campos quando selecionar um pet -->
    <script>
    document.getElementById("petSelect").addEventListener("change", function() {
        // Pega a opção selecionada
        let option = this.selectedOptions[0];

        // Preenche os campos com os dados do pet selecionado
        document.getElementById("especie").value = option.dataset.especie;
        document.getElementById("raca").value = option.dataset.raca;
        document.getElementById("idade").value = option.dataset.idade;
        document.getElementById("peso").value = option.dataset.peso;
        document.getElementById("sexo").value = option.dataset.sexo;
    });
    </script>

<?php
// Inclui o rodapé
include 'includes/footer.php';
?>