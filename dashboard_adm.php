<?php
// Inicia a sessão para verificar se o usuário está logado
session_start();
// Inclui o arquivo de conexão com o banco de dados
require_once __DIR__ . '/includes/conexao.php';

// Verifica se o usuário está logado (se existe ID e email na sessão)
if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_email'])) {
    // Se não estiver logado, redireciona para a página inicial
    header('Location: ../index.php');
    exit; // Para a execução do script
}

// Inclui o cabeçalho da área administrativa
include 'includes/header_adm.php';
?>

<!-- Cabeçalho da página -->
<header class="masthead">
    <div class="container px-5">
        <div class="row gx-5 align-items-center">
            <div class="col-lg-6">
                <div class="mb-5 mb-lg-0 text-center text-lg-start">
                    <h1 class="display-1 lh-1 mb-3">Bem-vindo, Administrador!</h1>
                    <p class="lead fw-normal text-muted mb-5">
                        Agora você está logada. Confira e gerencie as consultas abaixo.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/img/menina.png" alt="Imagem de animais" class="img-fluid">
            </div>
        </div>
    </div>
</header>

<main>
<section class="py-5">
<div class="container px-5">
<div class="row gx-5">
<div class="col-12">
<h2 class="display-6 mb-4">Consultas Pendentes</h2>

<!-- FORMULÁRIO DE FILTRO POR DATA -->
<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" action="" class="d-flex">
            <input type="date" name="data_filtro" class="form-control me-2" 
                   value="<?= isset($_GET['data_filtro']) ? htmlspecialchars($_GET['data_filtro']) : '' ?>">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <?php if(isset($_GET['data_filtro'])): ?>
                <!-- Botão para limpar o filtro -->
                <a href="dashboard_adm.php" class="btn btn-secondary ms-2">Limpar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Exibe mensagem de sucesso se existir na URL -->
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success text-center">
        <?= htmlspecialchars($_GET['msg']); ?>
    </div>
<?php endif; ?>

<?php
// Query base para buscar consultas
$sql = "SELECT 
            c.ID_consulta, 
            a.Nome AS NomeAnimal, 
            u.Nome AS NomeDono,
            u.Email, u.Telefone, u.CPF,
            a.Especie, a.Raca, a.Idade, a.Peso, a.Sexo, a.Observacao AS ObsAnimal,
            c.Procedimento, c.Data_consulta, c.Horario, c.Observacao AS ObsConsulta, 
            c.Status, c.motivo_cancelamento
        FROM consulta c
        JOIN animal a ON c.ID_Animal = a.ID_Animal
        JOIN usuario u ON a.idDono_animal = u.ID_usuario
        WHERE 1=1"; // 1=1 para facilitar adição de condições

// Array para armazenar os parâmetros da consulta
$params = [];

// Adiciona filtro por data se existir na URL
if (isset($_GET['data_filtro']) && !empty($_GET['data_filtro'])) {
    $sql .= " AND c.Data_consulta = :data_filtro";
    $params[':data_filtro'] = $_GET['data_filtro'];
}

$sql .= " ORDER BY c.Data_consulta ASC"; // Ordena por data

// Prepara e executa a consulta
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Tabela de consultas -->
<div class="table-responsive">
<table class="table table-striped table-hover"
    style="border-radius:10px; box-shadow:0 0 10px rgba(0,0,255,0.1); overflow:hidden;">
    <thead class="table" style="background-color:blue; color:white;">
        <tr>
            <th>NOME DO DONO</th>
            <th>ANIMAL</th>
            <th>ESPÉCIE</th>
            <th>DATA</th>
            <th>HORÁRIO</th>
            <th>STATUS</th>
            <th>AÇÃO</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($consultas)): ?>
            <!-- Mensagem quando não há consultas -->
            <tr><td colspan="7" class="text-center">Nenhuma consulta <?= isset($_GET['data_filtro']) ? 'encontrada para esta data' : 'cadastrada' ?>.</td></tr>
        <?php else: ?>
            <!-- Loop através de cada consulta -->
            <?php foreach ($consultas as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['NomeDono']) ?></td>
                    <td><?= htmlspecialchars($c['NomeAnimal']) ?></td>
                    <td><?= htmlspecialchars($c['Especie']) ?></td>
                    <td><?= date('d/m/Y', strtotime($c['Data_consulta'])) ?></td>
                    <td><?= htmlspecialchars($c['Horario']) ?></td>
                    <td>
                        <?php
                        // LÓGICA DO STATUS - verifica primeiro se foi cancelada
                        if (!empty($c['motivo_cancelamento'])) {
                            $status = "Cancelada";
                            $badgeClass = 'bg-danger';
                        } else {
                            // Se não foi cancelada, usa o status normal
                            $status = $c['Status'] ?? 'Pendente';
                            $badgeClass = match ($status) {
                                'Aceita' => 'bg-success',
                                'Pendente' => 'bg-warning text-dark',
                                'Recusada' => 'bg-danger',
                                'Cancelada' => 'bg-secondary',
                                default => 'bg-dark'
                            };
                        }
                        ?>
                        <!-- Exibe o status com badge colorido -->
                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                    </td>
                    <td>
                        <!-- Botão para abrir modal de detalhes -->
                        <button class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#detalhesModal"
                            data-id="<?= $c['ID_consulta'] ?>"
                            data-dono="<?= htmlspecialchars($c['NomeDono']) ?>"
                            data-animal="<?= htmlspecialchars($c['NomeAnimal']) ?>"
                            data-especie="<?= htmlspecialchars($c['Especie']) ?>"
                            data-raca="<?= htmlspecialchars($c['Raca']) ?>"
                            data-idade="<?= htmlspecialchars($c['Idade']) ?>"
                            data-peso="<?= htmlspecialchars($c['Peso']) ?>"
                            data-sexo="<?= htmlspecialchars($c['Sexo']) ?>"
                            data-procedimento="<?= htmlspecialchars($c['Procedimento']) ?>"
                            data-data="<?= htmlspecialchars($c['Data_consulta']) ?>"
                            data-horario="<?= htmlspecialchars($c['Horario']) ?>"
                            data-obsconsulta="<?= htmlspecialchars($c['ObsConsulta']) ?>"
                            data-obsanimal="<?= htmlspecialchars($c['ObsAnimal']) ?>"
                            data-telefone="<?= htmlspecialchars($c['Telefone']) ?>"
                            data-email="<?= htmlspecialchars($c['Email']) ?>"
                            data-cpf="<?= htmlspecialchars($c['CPF']) ?>">
                            Ver detalhes
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</div>
</div>
</div>
</section>
</main>

<!-- MODAL DE DETALHES DA CONSULTA -->
<div class="modal fade" id="detalhesModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color:blue;">
        <h5 class="modal-title" style="color:white;">Detalhes da Consulta</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <!-- Informações do Animal -->
          <div class="col-md-6">
            <h6><b>Animal:</b> <span id="det_nome_animal"></span></h6>
            <p><b>Espécie:</b> <span id="det_especie"></span></p>
            <p><b>Raça:</b> <span id="det_raca"></span></p>
            <p><b>Sexo:</b> <span id="det_sexo"></span></p>
            <p><b>Idade:</b> <span id="det_idade"></span></p>
            <p><b>Peso:</b> <span id="det_peso"></span> kg</p>
            <p><b>Observações do animal:</b> <span id="det_obsanimal"></span></p>
          </div>
          <!-- Informações do Dono -->
          <div class="col-md-6">
            <h6><b>Dono:</b> <span id="det_nome_dono"></span></h6>
            <p><b>Telefone:</b> <span id="det_telefone"></span></p>
            <p><b>Email:</b> <span id="det_email"></span></p>
            <p><b>CPF:</b> <span id="det_cpf"></span></p>
          </div>
        </div>
        <hr>
        <!-- Informações da Consulta -->
        <p><b>Procedimento:</b> <span id="det_procedimento"></span></p>
        <p><b>Data:</b> <span id="det_data"></span></p>
        <p><b>Horário:</b> <span id="det_horario"></span></p>
        <p><b>Observações da consulta:</b> <span id="det_obsconsulta"></span></p>
      </div>
      <div class="modal-footer">
        <!-- Botões de ação -->
        <a id="btnAceitar" class="btn btn-success">Aceitar</a>
        <a id="btnRecusar" class="btn btn-danger">Recusar</a>
        <button class="btn btn-secondary" style="background-color:blue;" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Script para preencher o modal com os dados da consulta -->
<script>
document.addEventListener("click", function(e) {
  // Quando clicar em um botão com data-id (botão "Ver detalhes")
  if (e.target.matches("[data-id]")) {
    const b = e.target.dataset; // Pega todos os atributos data-*
    
    // Preenche as informações do animal
    document.getElementById("det_nome_animal").textContent = b.animal;
    document.getElementById("det_especie").textContent = b.especie;
    document.getElementById("det_raca").textContent = b.raca;
    document.getElementById("det_sexo").textContent = b.sexo;
    document.getElementById("det_idade").textContent = b.idade;
    document.getElementById("det_peso").textContent = b.peso;
    document.getElementById("det_obsanimal").textContent = b.obsanimal;

    // Preenche as informações do dono
    document.getElementById("det_nome_dono").textContent = b.dono;
    document.getElementById("det_telefone").textContent = b.telefone;
    document.getElementById("det_email").textContent = b.email;
    document.getElementById("det_cpf").textContent = b.cpf;

    // Preenche as informações da consulta
    document.getElementById("det_procedimento").textContent = b.procedimento;
    document.getElementById("det_data").textContent = b.data;
    document.getElementById("det_horario").textContent = b.horario;
    document.getElementById("det_obsconsulta").textContent = b.obsconsulta;

    // Configura os links dos botões Aceitar e Recusar
    document.getElementById("btnAceitar").href = "crud/atualizar_status_consulta.php?id=" + b.id + "&acao=aceitar";
    document.getElementById("btnRecusar").href = "crud/atualizar_status_consulta.php?id=" + b.id + "&acao=recusar";
  }
});
</script>

<?php include 'includes/footer.php'; ?>