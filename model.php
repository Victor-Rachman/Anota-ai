<?php
 //// PARA ENVIO DE EMAILS PHPMAILER //////

//// PARA ENVIO DE EMAILS PHPMAILER //____
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Importação dos ficheiros da pasta PHPMailer-master
require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';

  // mostra TODOS os erros do php
  ini_set('display_errors', 1); 
  error_reporting(E_ALL);

  //aumenta o tempo do cookie
  $tempoSessao = 60480;
  ini_set('session.gc_maxlifetime', $tempoSessao);
  session_set_cookie_params($tempoSessao);

  // inicia a sessao ou reinicia
  session_start();


  //#####################################################################################################################
  //Caminho do site só troca pra testar local
 $url_ini = "/";
 //####################################################################


  if ( !isset ( $_SESSION['estoqueMinimo'] ) ) {
     $_SESSION['estoqueMinimo'] = 5;
  } 

  ///////////////////////////////////////////////////////////
  // util.php //// funcao de conexao 14-8-2023
  // ajustes feitos em 16-8-2026
  ///////////////////////////////////////////////////////////
  function conecta ($params = "")
  // declare dessa forma pra poder omitir o parametro
  {
    if ($params == "") {  // se a string nao chegou, use essa:
       $params="pgsql:host=projetoscti.com.br;port=54432;dbname=loja5a;user=loja5a;password=YtjCSCZAWT5f3N24";
    }

    try {
      $varConn = new PDO($params);
      return $varConn;
    } catch (PDOException $e) {
      echo "Nao foi possivel abrir, tente mais tarde ! <br><br>
            <i>(Motivo: ".$e->getMessage().")</i>";
      exit;  
    }
  }
   

  //
  // Funcões 
  //
  function modificaSQL($sql, $parametros, $conn) {
    try {
        $variavel = $conn -> prepare($sql);
        $variavel -> execute($parametros);
        return $variavel;
    } catch (PDOException $e) {
        mostraInfo("Erro na conexão com o servidor.");
    }
}

function mostraInfo($mensagem = "") {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION["mensagem"] = $mensagem;
    header("Location: /info.php");
    exit;
}

function voltarPagina($pagina = "") {
    header("Location: $pagina");
    exit;
}

function verificarLogin() {
    if (session_status() != PHP_SESSION_ACTIVE) session_start();
    return isset($_SESSION["usuario_id"]) ? true : false;
}

function verificarAdmin() {
    if (session_status() != PHP_SESSION_ACTIVE) session_start();
    if (!($_SESSION["usuario_admin"] ?? false)) voltarInfo("Você não tem permissão para acessar essa página");
}

function echoFechar($mensagem = "") {
    echo $mensagem;
    exit;
}



  ///////////////////////////////////////////////////////////
  /*
  * ExecutaSQL frases sql
  * marcelo c peres - 2023
  * ajustes em 16-8-2026
  */

  function ExecutaSQL( $paramConn, $paramSQL ) 
  {
    // exec eh usado para update, delete, insert
    // retorna TRUE se houve linhas afetadas
    $linhas = $paramConn->exec($paramSQL);
    return ($linhas > 0); // TRUE se o comando funciounou !!
  }

  function cadastra( $paramLogin, $paramSenha, $paramTel, $paramNome, $paramFoto) 
  {
    // cadastra o usuario
    $conn = conecta();

    $busca = $conn->query("SELECT id_usuario, email, excluido FROM usuario WHERE (not excluido) AND email = '$paramLogin'");

    if(!$busca->fetch())
    {
      $busca = $conn->query("SELECT id_usuario, email, excluido FROM usuario WHERE email = '$paramLogin'");
      if($busca)
        $conn->exec("DELETE FROM usuario WHERE email = '$paramLogin'");
      $linhas = $conn->exec("INSERT INTO usuario (nome, email, telefone, senha, imagem, admin, excluido) 
                VALUES ('$paramNome', '$paramLogin', '$paramTel', '$paramSenha', '$paramFoto', false, false)");
      if($linhas > 0)
        return $conn->lastInsertId();
      return 0;
    }
  }

  function Raiz() {
    return str_replace('\\', '/loja5a/', $_SERVER['DOCUMENT_ROOT']);
  } 

  // agosto 2026 - Marcelo C Peres 
  function ImagemJaExiste ($paramImagem) 
  {
    $caminhoFisico = Raiz()."/$paramImagem";
    return file_exists($caminhoFisico);
  }

  ///////////////////////////////////////////////////////////
  // ValorSQL 
  // retorna o valor de um campo de um select
  // Set 2023 - Marcelo C Peres 
  function ValorSQL( $pConn, $pSQL ) 
  {
   $linha = $pConn->query($pSQL)->fetch();
   if ( $linha ) { 
       return $linha[0]; // equivale a retornar o valor do campo
   } else { 
       return "0"; 
   }
  }

  ///////////////////////////////////////////////////////////
  /**
  * Funcao para gerar senhas aleatorias
  *
  * @author    Thiago Belem <contato@thiagobelem.net>
  *
  * @param integer $tamanho Tamanho da senha a ser gerada
  * @param boolean $maiusculas Se ter  letras mai sculas
  * @param boolean $numeros Se ter  n meros
  * @param boolean $simbolos Se ter  s mbolos
  *
  * @return string A senha gerada
  */
  
  function GeraSenha($tamanho = 8, $maiusculas = true, $numeros = true, $simbolos = false)
  {
    //$lmin = 'abcdefghijklmnopqrstuvwxyz';
    $lmai = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $num = '1234567890';
    $simb = '!@#$%*-';
    $retorno = '';
    $caracteres = '';

    //$caracteres .= $lmin;
    if ($maiusculas) $caracteres .= $lmai;
    if ($numeros)    $caracteres .= $num;
    if ($simbolos)   $caracteres .= $simb;

    $len = strlen($caracteres);
    
    for ($n = 1; $n <= $tamanho; $n++) {
        $rand = mt_rand(1, $len);
        $retorno .= $caracteres[$rand-1];
    }
    
    return $retorno;
  }


  ///////////////////////////////////////////////////////////
  //////  funcao de login
  //////  11-9-2023
  function ValidaLogin (&$id, $paramLogin, $paramSenha, &$paramNome, 
                        &$paramFoto, &$paramAdmin)  
  {
   $conn = conecta();  
   $varSQL = " select id_usuario, nome,senha,admin,imagem from usuario 
               where (not excluido) and email = :paramLogin "; 
   $select = $conn->prepare($varSQL);
   $select->bindParam(':paramLogin',$paramLogin);
   $select->execute();
   $linha = $select->fetch();

   $id = -1;
   $paramAdmin = false;
   $paramNome  = "";
   $paramFoto  = "";
   $autenticado = false;

   if ( $linha ) {
        $autenticado = password_verify($paramSenha, $linha['senha']);
        
        if ( $autenticado ) {
           $id = $linha['id_usuario'];
           $paramAdmin = $linha['admin'];
           $paramNome  = $linha['nome'];       
           $paramFoto  = $linha['imagem']; 
        }        
   } 

   return $autenticado;

  }

  ///////////////////////////////////////////////////////////
  //////  funcao de definir cookie
  //////  11-9-2023
  function DefineCookie($paramNome, $paramValor, $paramMinutos) 
  {
   setcookie($paramNome, $paramValor, time() + $paramMinutos * 60); 
  }

  ///////////////////////////////////////////////////////////
  //////  funcao matar cookie
  //////  16-8-2026
  function MatarCookie($paramNome) 
  {
   setcookie($paramNome,"", time() - 3600); 
  }

  //////////////////////////////////////////////////////////////// 
  // Envio de emails
  // Marcelo C Peres 2023
  /* Exemplo: 
     if ( EnviaEmail ('fulano@fulano','Feliz Aniversario',
                      '<html><body>Feliz niver</body></html>') 
     {
      echo 'enviado com sucesso';
     }
  */   
     
  /*
  function EnviaEmail ( $pEmailDestino, $pAssunto, $pHtml, 
                        $pUsuario = "seu_email_aqui", 
                        $pSenha = "sua_senha_aqui", 
                        $pSMTP = "smtp.gmail.com" )   
  {   
      
   try {
 
     //cria instancia de phpmailer
     echo "<br>Tentando enviar para $pEmailDestino...";
     $mail = new PHPMailer(); 
     $mail->IsSMTP();  
  
     // servidor smtp
     $mail->Host = $pSMTP;
     $mail->SMTPAuth = true;      // requer autenticacao com o servidor                         
     $mail->SMTPSecure = 'tls';                            
      
     $mail-> SMTPOptions = array (
       'ssl' => array (
       'verificar_peer' => false,
       'verify_peer_name' => false,
       'allow_self_signed' => true ) );
      
     $mail->Port = 587;      
      
     $mail->Username = $pUsuario; 
     $mail->Password = $pSenha; 
     $mail->From = $pUsuario; 
     $mail->FromName = "Suporte de senhas"; 
  
     $mail->AddAddress($pEmailDestino, "Usuario"); 
     $mail->IsHTML(true); 
     $mail->Subject = $pAssunto; 
     $mail->Body = $pHtml;
     $enviado = $mail->Send(); 
       
     if (!$enviado) {
        echo "<br>Erro: " . $mail->ErrorInfo;
     } else {
        echo "<br><b>Enviado!</b>";
     }
     return $enviado;         
      
   } catch (phpmailerException $e) {
     echo $e->errorMessage(); // erros do phpmailer
   } catch (Exception $e) {
     echo $e->getMessage();  // erros da aplicacao - gerais
   }      
  }

  // -----------------------------------------------------------
  // funcao que recebe imagem
  // maio/2026
  // -----------------------------------------------------------

  /*
   nessa versão a funcao recebe o arquivo, 
   salva e retorna o nome criado
   versao 2 de 16/8/2026
  */
    function salvaUpload($nomeProduto, $pasta, $paramFiles, $paramCampo)
    {   
     // ISSET verifica se a variavel existe !!  
     //var_dump($paramFiles); 
     if ( isset( $paramFiles[$paramCampo]) && $paramFiles[$paramCampo]['error']=== UPLOAD_ERR_OK ) {

            if(!is_dir($pasta)) {
                mkdir($pasta, 0775, true);
            }
            // obtem a extensão do arquivo
            $ext = pathinfo($paramFiles[$paramCampo]['name'],
                   PATHINFO_EXTENSION);
            $caminhoCompleto = "$pasta/$nomeProduto.$ext";
            
            if(move_uploaded_file($paramFiles[$paramCampo]['tmp_name'], $caminhoCompleto)) {
                echo "Arquivo enviado com sucesso!";
             return $caminhoCompleto;
            }
        }
        return null;
    }

  function salvaUpload2($paramFiles,$paramCampo)
  {   
    // obtem a extensão do arquivo
    $ext = pathinfo($paramFiles[$paramCampo]['name'],PATHINFO_EXTENSION);
    // cria o novo nome do arquivo
    $novoNome = uniqid('', true);
    $arquivoNovo = "/imagens/$novoNome.$ext";
    
    try {
        if ( move_uploaded_file($paramFiles[$paramCampo]['tmp_name'], 
            Raiz().$arquivoNovo) ) {
            echo "<br>Arquivo $arquivoNovo criado com sucesso.\n";
        } else { echo "erro"; }
    } catch (PDOException $e) { // se der erro ...
        $arquivoNovo = "";
        echo "Erro, verifique o arquivo se a pasta imagens existe<br>
              (Motivo ".$e->getMessage().")";
    }   
    return $arquivoNovo;  
  }

  function SaiSeHacker()
  {
    $autorizadoAdmin =
       ( ( isset( $_SESSION['CarvalhosUnidos'] ) ) and
         ( $_SESSION['CarvalhosUnidos'] == true ) );

    // se nao for
    if ( !$autorizadoAdmin ) {
       echo "<script>window.location.href = ".$url_ini."'index.php';</script>";
      // ou header('HTTP/1.0 403 Forbidden');
      // echo "Acesso não autorizado.";
       exit;   //// encerra a pagina e qquer conteudo lido
    }
  }

  function salva_sessao($id, $paramNome, $paramAdmim)
  {
      $_SESSION['id'] = $id;
      $_SESSION['nome'] = $paramNome;
      if($paramAdmim)
        $_SESSION['CarvalhosUnidos'] = true;
      else
        $_SESSION['CarvalhosUnidos'] = false;
  }

  function fecha_sessao()
  {
    unset($_SESSION['id']);
    unset($_SESSION['nome']);
    unset($_SESSION['CarvalhosUnidos']);
  }

  function EnviaEmail($titulo, $texto, $destino)
  {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';               
    $mail->SMTPAuth   = true;
    $mail->Username   = 'anotaai.original@gmail.com';         
    $mail->Password   = 'gikr ivox enrn clsw';      
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;                          
    $mail->CharSet    = 'UTF-8';

    
    $mail->setFrom('anotaai.original@gmail.com', 'Anota ai');
    $mail->addAddress($destino, "Usuario");

    
    $mail->isHTML(true);
    $mail->Subject = $titulo;
    $mail->Body    = $texto;
    $mail->AltBody = 'E-mail Anota-ai';

    $mail->send();

  }

?>