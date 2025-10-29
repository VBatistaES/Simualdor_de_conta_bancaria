# 💰 Simulador de Conta Bancária em PHP

Este projeto é um **simulador de conta bancária** desenvolvido em **PHP**, executado diretamente no **terminal (CLI)**.
Ele permite realizar operações básicas de uma conta: **consultar saldo, sacar, depositar** e **encerrar o programa**.

---

## 📌 Funcionalidades

* ✅ Exibe o nome do titular e o saldo atual.
* ✅ Permite consultar o saldo a qualquer momento.
* ✅ Realiza saques com validação de saldo insuficiente.
* ✅ Permite realizar depósitos com valor mínimo de **R$100,00**.
* ✅ Exibe mensagens de erro para entradas inválidas.
* ✅ Finaliza o programa de forma amigável ao escolher a opção “Sair”.

---

## 🛠️ Pré-requisitos

Antes de rodar o projeto, é necessário ter instalado:

* [PHP](https://www.php.net/downloads.php) (versão 7.4 ou superior)

Para verificar se o PHP está instalado corretamente, digite no terminal:

```bash
php -v
```

---

## ▶️ Como executar

Clone o repositório:

```bash
git clone https://github.com/VBatistaES/SimuladorContaBancaria.git
```

Entre na pasta do projeto:

```bash
cd SimuladorContaBancaria
```

Execute o programa no terminal:

```bash
php Caixa.php
```

---

## 📖 Exemplo de uso

```text
******************************
Vitor Batista
Saldo: R$1000
******************************
Selecione uma opção:
 1. Consultar saldo atual
 2. Sacar valor
 3. Depositar valor
 4. Sair
```

**Exemplo 1 — Sacar valor**

```
2
Quanto desejaria sacar?
500
Saque realizado! Seu novo saldo é de R$500
```

**Exemplo 2 — Depositar valor**

```
3
Qual valor gostaria de depositar?
50
O valor mínimo para depósito é de R$100,00.
```

---

## 📂 Estrutura do projeto

📦 SimuladorContaBancaria
┣ 📜 Caixa.php # Código principal
┗ 📜 README.md

---

## 🚀 Melhorias futuras

* Adicionar autenticação com senha.
* Criar histórico de transações (extrato).
* Implementar interface web com HTML/CSS/PHP.
* Permitir múltiplos usuários e contas.

---

## 👨‍💻 Autor

Projeto desenvolvido por **Vitor Batista** 💻
📌 Formado em **Análise e Desenvolvimento de Sistemas**
📌 Desenvolvedor **PHP**

| [<img src="https://avatars.githubusercontent.com/u/129802935?v=4" width=115><br><sub>Vitor Batista</sub>](https://github.com/VbatistaES) |
| :--------------------------------------------------------------------------------------------------------------------------------------: |
