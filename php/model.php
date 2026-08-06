<?php

function conecta($paramString = "")
    {   
        if ($paramString=="")
            $string_conexao = "pgsql:host=localhost; port=5432; 
                 dbname=cursos; 
                 user=postgres; password=postgres";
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
?>