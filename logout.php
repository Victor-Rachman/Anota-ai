<?php

include $url_ini.'model.php';

session_unset();
session_destroy();

header("Location: ".$url_ini.".index.php");
exit;

?>