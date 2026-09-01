<?php

function conecta($paramString = "")
    {   
        if ($paramString=="")
            $string_conexao = "pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24";
        else {
            $string_conexao = $paramString;
        }

        try { 
          $c = new PDO($string_conexao);
        } catch (PDOException $e) { 
          echo "Serviço indisponivel no momento, 
                tente mais tarde !<br>".$e->getMessage();
          exit;
        }          
        return $c;
    }
/*pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24 */

                 // funcao que recebe imagem
    // maio/2026
    // -----------------------------------------------------------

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
?>