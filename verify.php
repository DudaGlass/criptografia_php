<?php

$senha = "123456";

$hash = password_hash($senha, PASSWORD_DEFAULT);

if(password_verify("123456", $hash)){
    echo "Senha válida!";
}else{
    echo "Senha inválida!";
}

?>