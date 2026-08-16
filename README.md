# Sistema de Cadastro de Candidato

## Sobre o projeto

Este projeto consiste em um formulário de cadastro de candidatos desenvolvido utilizando **HTML, CSS e PHP**.

O usuário preenche seus dados profissionais e envia o formulário. Os dados são recebidos pelo PHP e apresentados em uma página de confirmação.

O projeto também utiliza um arquivo CSS separado para manter a estrutura e a aparência do site organizadas.

## Estrutura do projeto

```text
cadastro/
│
├── cadastro.html
├── processaCadastro.php
├── style.css
└── README.md
```

### `cadastro.html`

Contém a estrutura do formulário de cadastro.

O formulário possui os seguintes campos:

* Nome completo
* Idade
* Profissão
* Salário pretendido
* Experiência anterior

Os dados são enviados para o arquivo `processaCadastro.php` através do método `POST`.

### `processaCadastro.php`

É responsável por receber os dados enviados pelo formulário utilizando `$_POST`.

Depois de receber as informações, o PHP apresenta os dados cadastrados na tela.

Também são utilizadas funções como `htmlspecialchars()` para evitar que códigos HTML sejam interpretados como conteúdo enviado pelo usuário.

### `style.css`

Contém toda a estilização do projeto.

A separação do CSS em um arquivo próprio facilita a organização e permite que as duas páginas utilizem o mesmo estilo.

## Tecnologias utilizadas

* HTML5
* CSS3
* PHP
* XAMPP

## Como executar o projeto

### 1. Instalar o XAMPP

Instale o XAMPP para ter um servidor Apache capaz de executar arquivos PHP.

### 2. Iniciar o Apache

Abra o painel do XAMPP e inicie o módulo **Apache**.

### 3. Colocar o projeto na pasta do XAMPP

Copie a pasta `cadastro` para:

```text
C:\xampp\htdocs\
```

A estrutura deverá ficar:

```text
C:\xampp\htdocs\cadastro\
```

Dentro dela estarão os arquivos:

```text
cadastro.html
processaCadastro.php
style.css
README.md
```

### 4. Acessar o projeto

Abra o navegador e acesse:

```text
http://localhost/cadastro/cadastro.html
```

### 5. Preencher o formulário

Preencha todos os campos solicitados e clique no botão **Cadastrar**.

O formulário enviará os dados para:

```text
processaCadastro.php
```

O PHP processará as informações e exibirá uma página com os dados cadastrados.

## Funcionamento

O formulário utiliza:

```html
<form action="processaCadastro.php" method="POST">
```

O atributo `action` indica para qual arquivo os dados serão enviados.

O atributo `method="POST"` define como os dados serão enviados.

No PHP, os dados são recebidos através de:

```php
$_POST["nome"];
$_POST["idade"];
$_POST["profissao"];
$_POST["salario"];
$_POST["experiencia"];
```

Depois disso, as informações são apresentadas na página de resultado.

## Objetivo

O objetivo deste projeto é demonstrar o funcionamento básico de um formulário web integrado ao PHP, mostrando como uma página HTML pode enviar informações para um servidor e como o PHP pode receber e processar esses dados.

## Observação

Neste projeto, os dados são recebidos e apresentados durante o processamento, mas **não são armazenados permanentemente em um banco de dados ou arquivo**.
