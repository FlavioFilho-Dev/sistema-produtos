# 📦 Sistema de Gerenciamento de Produtos

## Sobre o Projeto

O **Sistema de Gerenciamento de Produtos** é uma aplicação web simples e funcional para cadastro, edição e exclusão de produtos. Desenvolvido com **PHP**, **HTML**, **CSS** e **MySQL**, o projeto aplica operações CRUD completas com foco em segurança básica e uma interface moderna no estilo **Glassmorphism**.

---

## 🌟 Funcionalidades Principais

* **Listagem de Produtos:** Visualize todos os produtos cadastrados em uma tabela organizada e responsiva.
* **Cadastro:** Adicione novos produtos com nome, descrição e preço via formulário validado.
* **Edição:** Selecione qualquer produto para abrir um formulário pré-preenchido e atualizar seus dados.
* **Exclusão:** Remova produtos com confirmação para evitar exclusões acidentais.
* **Mensagens de Feedback:** Notificações de sucesso ou erro após cada operação.
* **Validação Dupla:** Validação no front-end (HTML5) e no back-end (PHP) para garantir integridade dos dados.

---

## 🛠️ Tecnologias Utilizadas

* **PHP 8+** (Lógica de back-end e operações CRUD)
* **MySQL / MariaDB** (Banco de dados relacional)
* **PDO + Prepared Statements** (Segurança contra SQL Injection)
* **HTML5 + CSS3** (Interface e responsividade)
* **Glassmorphism** (Estilo visual moderno com tema escuro)
* **XAMPP** (Ambiente de desenvolvimento local)

---

## 🗂️ Estrutura do Projeto

```
sistema_produtos/
├── banco_de_dados.sql        # Script SQL para criar o banco e a tabela
├── index.php                 # Listagem de produtos
├── cadastrar.php             # Formulário de cadastro
├── editar.php                # Formulário de edição
├── excluir.php               # Processador de exclusão
├── css/
│   └── estilo.css            # Estilos da interface
└── includes/
    ├── config.php            # Configuração da conexão PDO
    └── funcoes.php           # Funções auxiliares compartilhadas
```

---

## 💻 Como Rodar o Projeto Localmente

### Pré-requisitos

Você precisa ter o **XAMPP** instalado em sua máquina.
Consulte: https://www.apachefriends.org/pt_br/index.html

### Instalação

1. Clone o repositório:

```bash
git clone https://github.com/FlavioFilho-Dev/sistema-produtos.git
```

2. Copie a pasta do projeto para o diretório do XAMPP:

```
C:\xampp\htdocs\sistema_produtos
```

3. Inicie o **Apache** e o **MySQL** no XAMPP Control Panel.

4. Acesse o phpMyAdmin e importe o script SQL:

```
http://localhost/phpmyadmin
```

> Crie um banco chamado `sistema_produtos` e importe o arquivo `banco_de_dados.sql`.

5. Acesse o sistema no navegador:

```
http://localhost/sistema_produtos/
```

---

## 🔒 Segurança

* Consultas com **PDO + Prepared Statements** — proteção contra SQL Injection
* Saída HTML com **`htmlspecialchars`** — proteção contra XSS
* Exclusão aceita apenas requisições **POST** — evita remoção acidental via URL
* IDs validados com **`FILTER_VALIDATE_INT`** antes de qualquer consulta

---

## 👨‍💻 Autor

Feito com ❤️ por **Flavio Filho**

* [GitHub](https://github.com/FlavioFilho-Dev)
* [LinkedIn](https://www.linkedin.com/in/flavio-marques-dev)