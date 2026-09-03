<?php include "_header.php"; ?>

    <link rel="stylesheet" href="css/login.css" />
    
    <!-- CONTEÚDO PRINCIPAL (LOGIN) -->
    <main>
      <div class="login-card">
        <div class="login-cabecalho">
          <h1>Cadastre sua Conta</h1>
          <p>Insira seus dados para continuar</p>
        </div>

        <form>
          
            <div class="form-grupo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" placeholder="seu nome">
            </div>
          
            <div class="form-grupo">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" placeholder="(14) 9991-91991">
            </div>
          
            <div class="form-grupo">
            <label for="email">E-mail</label>
            <input type="email" id="email" placeholder="seu@email.com" />
          </div>

          <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" placeholder="••••••••" />
          </div>

          <div class="form-grupo">
            <label for="confirm_senha">Confirme sua senha </label>
                <input type="password" id="confirm_senha" placeholder="••••••••">
            </label>
          </div>

          <div class="form-opcoes">
            <label class="lembrar-me">
              <input type="checkbox" />
              <span>Lembrar de mim</span>
            </div>

          <button type="button" class="btn-entrar">Finalizar cadastro</button>
        </form>

        <div class="login-rodape">
          <p>
            
          </p>
        </div>
      </div>
    </main>

    <!-- BOTÃO FLUTUANTE -->
    <a href="#topo" id="btnVoltarTopo">↑</a>

<?php include "_rodape.php"; ?>