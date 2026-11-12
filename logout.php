<?php

include 'model.php';

//destroi as sessoes, deslogando o usuario
session_unset();
session_destroy();

header("Location: ".$url_ini."index.php");
exit;

?>