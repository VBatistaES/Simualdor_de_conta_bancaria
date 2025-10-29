<?php

$nome = "Vitor Batista";
$saldo = 1000;

while (true) {
    echo "******************************\n";
    echo $nome . "\n";
    echo "Saldo: R$" . $saldo . "\n";
    echo "******************************\n";
    echo "Selecione uma opção:\n";
    echo " 1. Consultar saldo atual\n";
    echo " 2. Sacar valor\n";
    echo " 3. Depositar valor\n";
    echo " 4. Sair\n";

    $opcaoSelecionada = (int) fgets(STDIN);

    if ($opcaoSelecionada === 1) {
        echo "Seu saldo atual é de R$" . $saldo . "\n\n";
    } 
    else if ($opcaoSelecionada === 2) {
        echo "Quanto desejaria sacar?\n";
        $saque = (float) fgets(STDIN);

        if ($saldo < $saque) {
            echo "O saldo atual de R$" . $saldo . " é menor que o valor de saque R$" . $saque . "\n\n";
            continue;
        }

        $saldo -= $saque;
        echo "Saque realizado! Seu novo saldo é de R$" . $saldo . "\n\n";
    } 
    else if ($opcaoSelecionada === 3) {
        echo "Qual valor gostaria de depositar?\n";
        $deposito = (float) fgets(STDIN);

        if ($deposito < 100) {
            echo "O valor mínimo para depósito é de R$100,00.\n\n";
            continue;
        }

        $saldo += $deposito;
        echo "Depósito realizado! Seu novo saldo é de R$" . $saldo . "\n\n";
    } 
    else if ($opcaoSelecionada === 4) {
        echo "Até logo, $nome!\n";
        break;
    } 
    else {
        echo "Digite uma opção válida entre 1 e 4.\n\n";
        continue;
    }
}