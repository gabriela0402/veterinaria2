<?php
include 'includes/header.php';
?>
<section class="d-flex align-items-center"
  style="background-color: #f8f9fa; padding-top: 100px; padding-bottom: 100px; min-height: 100vh;">
  <div class="container py-5">
    
    <!-- Mensagens de erro -->
    <?php if (isset($_SESSION['erro'])): ?>
    <div class="row justify-content-center mb-4">
      <div class="col-md-6 col-lg-5">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php 
          echo $_SESSION['erro']; 
          unset($_SESSION['erro']); // Limpa a mensagem após exibir
          ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="row align-items-center justify-content-center">

      <!-- Coluna do formulário (à esquerda) -->
      <div class="col-md-6 col-lg-5">
        <form action="crud/form_cadastrar.php" method="POST" style="background-color: #fff; border: 1px solid #00569d; border-radius: 15px; padding: 30px;">

          <!-- Nome -->
          <div class="form-outline mb-3">
            <strong class="form-label"  for="nome" style="color:#00569d">Nome:</strong>
            <input type="text" id="nome" name="nome" class="form-control form-control-lg" placeholder="Digite seu nome" maxlength="80" required />
          </div>

          <!-- Telefone -->
          <div class="form-outline mb-3">
            <strong class="form-label"  for="telefone" style="color:#00569d">Telefone:</strong>
            <input type="tel" id="telefone" name="telefone" class="form-control form-control-lg" placeholder="(xx) xxxxx-xxxx" maxlength="15" required />
            <small class="text-muted">Formato: (11) 99999-9999 (11 dígitos)</small>
          </div>

          <!-- CPF -->
          <div class="form-outline mb-3">
            <strong class="form-label"  for="cpf" style="color:#00569d">CPF:</strong>
            <input type="text" id="cpf" name="cpf" class="form-control form-control-lg" placeholder="000.000.000-00" maxlength="14" required />
            <small class="text-muted">Formato: 000.000.000-00 (11 dígitos)</small>
          </div>

          <!-- Email -->
          <div class="form-outline mb-3">
            <strong class="form-label" for="email" style="color:#00569d">Email:</strong>
            <input type="email" id="email" name="email" class="form-control form-control-lg" placeholder="seuemail@exemplo.com" maxlength="100" required />
          </div>

          <!-- Senha -->
          <div class="form-outline mb-4">
            <strong class="form-label" for="senha" style="color:#00569d">Senha:</strong>
            <input type="password" id="senha" name="senha" class="form-control form-control-lg" placeholder="********" minlength="6" maxlength="255" required />
            <small class="text-muted">Mínimo 6 caracteres</small>
          </div>

          <!-- Link de login -->
          <div class="text-center mb-4">
            <a href="login.php">Já tem uma conta?</a>
          </div>

          <!-- Botão de envio -->
          <button type="submit" class="btn btn-primary btn-lg w-100">Cadastrar</button>
        </form>
      </div>

    </div>
  </div>
</section>
<?php
include 'includes/footer.php';
?>

<script>
  // Máscara do telefone com limitação de 11 dígitos
  const telInput = document.getElementById('telefone');
  telInput.addEventListener('input', function () {
    let valor = this.value.replace(/\D/g, ''); // remove tudo que não é número
    valor = valor.substring(0, 11); // limita a 11 dígitos

    if (valor.length === 11) {
      this.value = `(${valor.substring(0,2)}) ${valor.substring(2,7)}-${valor.substring(7,11)}`;
    } else if (valor.length > 6) {
      this.value = `(${valor.substring(0,2)}) ${valor.substring(2,7)}-${valor.substring(7)}`;
    } else if (valor.length > 2) {
      this.value = `(${valor.substring(0,2)}) ${valor.substring(2)}`;
    } else if (valor.length > 0) {
      this.value = `(${valor}`;
    } else {
      this.value = valor;
    }
  });

  // Máscara do CPF com limitação de 11 dígitos
  const cpfInput = document.getElementById('cpf');
  cpfInput.addEventListener('input', function () {
    let valor = this.value.replace(/\D/g, ''); // só números
    valor = valor.substring(0, 11); // máximo 11 dígitos

    if (valor.length === 11) {
      this.value = `${valor.substring(0,3)}.${valor.substring(3,6)}.${valor.substring(6,9)}-${valor.substring(9,11)}`;
    } else if (valor.length > 9) {
      this.value = `${valor.substring(0,3)}.${valor.substring(3,6)}.${valor.substring(6,9)}-${valor.substring(9)}`;
    } else if (valor.length > 6) {
      this.value = `${valor.substring(0,3)}.${valor.substring(3,6)}.${valor.substring(6)}`;
    } else if (valor.length > 3) {
      this.value = `${valor.substring(0,3)}.${valor.substring(3)}`;
    } else {
      this.value = valor;
    }
  });

  // Validação do formulário antes de enviar
  document.querySelector('form').addEventListener('submit', function(e) {
    const cpf = document.getElementById('cpf').value.replace(/\D/g, '');
    const email = document.getElementById('email').value;
    const telefone = document.getElementById('telefone').value.replace(/\D/g, '');
    const senha = document.getElementById('senha').value;
    
    // Valida se o CPF tem exatamente 11 dígitos
    if (cpf.length !== 11) {
      e.preventDefault();
      alert('CPF deve conter exatamente 11 dígitos.');
      document.getElementById('cpf').focus();
      return;
    }
    
    // Valida se o telefone tem exatamente 11 dígitos
    if (telefone.length !== 11) {
      e.preventDefault();
      alert('Telefone deve conter exatamente 11 dígitos (com DDD).');
      document.getElementById('telefone').focus();
      return;
    }
    
    // Validação básica de email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      e.preventDefault();
      alert('Por favor, insira um email válido.');
      document.getElementById('email').focus();
      return;
    }
    
    // Valida se a senha tem pelo menos 6 caracteres
    if (senha.length < 6) {
      e.preventDefault();
      alert('A senha deve ter pelo menos 6 caracteres.');
      document.getElementById('senha').focus();
      return;
    }
  });

  // Prevenir entrada de caracteres inválidos
  document.getElementById('cpf').addEventListener('keypress', function(e) {
    const char = String.fromCharCode(e.keyCode);
    if (!/[\d\.-]/.test(char) && e.keyCode !== 8) {
      e.preventDefault();
    }
  });

  document.getElementById('telefone').addEventListener('keypress', function(e) {
    const char = String.fromCharCode(e.keyCode);
    if (!/[\d\(\)\s-]/.test(char) && e.keyCode !== 8) {
      e.preventDefault();
    }
  });

  // Validação em tempo real
  document.getElementById('telefone').addEventListener('blur', function() {
    const valor = this.value.replace(/\D/g, '');
    if (valor.length > 0 && valor.length !== 11) {
      this.classList.add('is-invalid');
    } else {
      this.classList.remove('is-invalid');
    }
  });

  document.getElementById('cpf').addEventListener('blur', function() {
    const valor = this.value.replace(/\D/g, '');
    if (valor.length > 0 && valor.length !== 11) {
      this.classList.add('is-invalid');
    } else {
      this.classList.remove('is-invalid');
    }
  });
</script>  
</body>
</html>