<?php

$senha = "123456";

$hash = sha1($senha);

echo "Senha original: " . $senha . "<br>";
echo "SHA1: " . $hash;

?>