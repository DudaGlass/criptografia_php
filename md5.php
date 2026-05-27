<?php

$senha = "123456";

$hash = md5($senha);

echo "Senha original: " . $senha . "<br>";
echo "MD5: " . $hash;

?>