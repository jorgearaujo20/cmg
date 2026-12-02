<?php

    include_once 'include/login/head.php';

?>
<style>
  /* Fundo dinâmico utilizando a imagem do QCG com cobertura total */
  body, .login-page-wrapper {
    font-family: system-ui, -apple-system, sans-serif;
    background-image: url('assets/img/fundo_light.png');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
  }
  
  /* Centralização Absoluta Dinâmica */
  .login-container-center {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 15px;
  }

  /* Card ultra transparente com efeito Frosted Glass */
  #app .card-primary {
    border: 1px solid rgba(255, 255, 255, 0.4) !important;
    border-radius: 24px !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    background: rgba(255, 255, 255, 0.45) !important; 
    backdrop-filter: blur(14px); 
    -webkit-backdrop-filter: blur(14px);
    overflow: hidden;
    padding: 16px;
  }
  
  /* 🎨 AJUSTADO: Cabeçalho com o Brasão da CMG centralizado */
  #app .card-header {
    background: transparent !important;
    border-bottom: none !important;
    padding: 24px 24px 10px 24px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-align: center;
  }
  
  /* Estilização da Logo em PNG */
  .brand-logo-top {
    width: 90px;
    height: auto;
    margin-bottom: 14px;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15)); /* Sombra suave sob o brasão */
  }

  #app .card-header h4 {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    letter-spacing: -0.5px;
    margin: 0 !important;
    text-transform: none !important;
  }
  #app .card-header::after {
    display: none !important;
  }

  /* Espaçamento e Rótulos */
  #app .card-body {
    padding: 14px 24px 24px 24px !important;
  }
  #app .form-group {
    margin-bottom: 20px !important;
  }
  #app .form-group label {
    font-size: 11px !important;
    font-weight: 800 !important;
    color: #312e81 !important; 
    text-transform: uppercase !important;
    letter-spacing: 0.5px;
    margin-bottom: 6px !important;
    display: block;
  }

  /* Inputs Customizados de Alta Performance */
  #app .input-group-premium {
    position: relative;
    display: flex;
    align-items: center;
  }
  #app .input-group-premium i.input-icon {
    position: absolute;
    left: 14px;
    color: #475569;
    font-size: 14px;
    transition: color 0.2s;
    pointer-events: none;
  }
  #app .form-control {
    height: 48px !important;
    border-radius: 12px !important;
    border: 1px solid rgba(15, 23, 42, 0.25) !important; 
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    padding: 0 14px 0 38px !important;
    background: rgba(255, 255, 255, 0.75) !important; 
    transition: all 0.2s ease-in-out !important;
    width: 100%;
    box-sizing: border-box;
    box-shadow: none !important;
  }
  #app .form-control:focus {
    background: #ffffff !important;
    border-color: #4f46e5 !important;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.2) !important;
    outline: none !important;
  }
  #app .form-control:focus + i.input-icon {
    color: #4f46e5;
  }

  /* Toggle de Visibilidade de Senha */
  .toggle-password-btn {
    position: absolute;
    right: 14px;
    background: transparent;
    border: none;
    color: #475569;
    cursor: pointer;
    font-size: 14px;
    outline: none !important;
    padding: 0;
  }
  .toggle-password-btn:hover {
    color: #0f172a;
  }

  /* Botão de Entrada Magnético */
  #app .btn-primary {
    background: linear-gradient(135deg, #4f46e5 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    height: 48px !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3) !important;
    transition: all 0.2s ease-in-out !important;
    cursor: pointer;
    letter-spacing: 0.5px;
    width: 100%;
  }
  #app .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45) !important;
    opacity: 0.95;
  }

  /* Feedback de Validação Fluido */
  #app .invalid-feedback {
    font-size: 11.5px;
    font-weight: 700;
    color: #b91c1c;
    margin-top: 5px;
    padding-left: 4px;
  }
</style>

<div id="app" class="login-page-wrapper">
  <section class="section">
    <div class="container login-container-center">
      <div class="row w-100 justify-content-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
          
          <div class="card card-primary animate__animated animate__fadeInUp">
            
            <div class="card-header">
              <img src="assets/img/cmg_brasao.png" class="brand-logo-top" alt="Brasão Casa Militar do Governador">
              <h4>Sistema MGT</h4>              
            </div>
            
            <div class="card-body">
              <form method="POST" id="form-login" class="needs-validation" novalidate="">
                
                <div class="form-group">
                  <label for="code">Matrícula</label>
                  <div class="input-group-premium">
                    <input id="code" type="text" class="form-control" name="code" tabindex="1" required autofocus maxlength="8" placeholder="coloque sua matrícula">
                    <i class="fas fa-id-card input-icon"></i>
                  </div>
                  <div class="invalid-feedback">
                    Preencha sua Matrícula para continuar.
                  </div>
                </div>
                
                <div class="form-group">
                  <div class="d-block">
                    <label for="senha" class="control-label">Senha</label>
                  </div>
                  <div class="input-group-premium">
                    <input id="senha" type="password" class="form-control" name="senha" tabindex="2" required placeholder="••••••••">
                    <i class="fas fa-lock input-icon"></i>
                    <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility()">
                      <i class="fas fa-eye" id="togglePasswordIcon"></i>
                    </button>
                  </div>
                </div>
                
                <div class="form-group" style="margin-top: 28px !important; margin-bottom: 0 !important;">
                  <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                    <i class="fas fa-sign-in-alt" style="margin-right: 6px; font-size: 13px;"></i> ACESSAR
                  </button>
                </div>
                
              </form>
            </div>
            
          </div></div>
      </div>
    </div>
  </section>
</div>

<script>
  function togglePasswordVisibility() {
    const passwordInput = document.getElementById('senha');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      toggleIcon.classList.remove('fa-eye');
      toggleIcon.classList.add('fa-eye-slash');
    } else {
      passwordInput.type = 'password';
      toggleIcon.classList.remove('fa-eye-slash');
      toggleIcon.classList.add('fa-eye');
    }
  }
</script>
<?php

    include_once 'app/login/modals/cad_usuario.php';

    include_once 'include/login/footer.php';

?>