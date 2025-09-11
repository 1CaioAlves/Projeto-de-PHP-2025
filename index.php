<?php
// Aqui vai código php

// Para criar variáveis, usamos o simbolo $ junto com nome que queremos dar a variavel
// O PHP é fracamente tipado, não precisamos declarar um tipo.
$nome = "Caio";



echo "<h1 style='color:red'>Olá, mundo!</h1>";
echo "Nome: " . $nome; // O Ponto Faz a concatenação (junção) de textos e variaveis

// Para variaveis de numeros, msó não colocar aspas
$anoNascimento = 1999;

// Calculos no php funcionam igual a todas as linguagens de programação
$idade = 2025 - $anoNascimento;
echo "<br> Idade: " . $idade;

//O PHP permite injetar variaveis dentro de textos com aspas duplas
echo "<p>Meu nome é $nome, nasci em $anoNascimento, e tenho $idade anos.</p>"
?>
<!-- Aqui vai código HTML --> 