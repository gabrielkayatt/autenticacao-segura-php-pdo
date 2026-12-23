# Autenticação Segura (PHP POO + PDO + bcrypt)

Módulo de autenticação web desenvolvido em **PHP orientado a objetos** com foco em boas práticas de segurança: **PDO com *prepared statements***, hashing de senhas com **bcrypt (`password_hash`/`password_verify`)** e **proteção de rotas via sessão**.

## Principais Recursos

- Formulário de login (`index.php`) com validação no servidor (`validar.php`)
- Consultas parametrizadas com PDO para prevenção contra **SQL Injection**
- Verificação de senha com `password_verify` sobre hash bcrypt armazenado no MySQL
- Middleware reutilizável (`includes/proteger.php`) para bloquear acesso não autenticado a páginas restritas (`painel.php`)
- Encerramento seguro de sessão (`logoff.php`)
- Utilitário `gerar-senha.php` para geração de novos hashes bcrypt

## Tecnologias Utilizadas

- PHP 8+ (POO, PDO, Sessions, `password_hash` / bcrypt)
- MySQL / MariaDB
- HTML5

## Pré-requisitos

- PHP 8.0+ com extensão `pdo_mysql`
- Servidor MySQL ou MariaDB

## Como Configurar o Banco de Dados e Executar

1. **Importe o banco de dados:**
   - Abra o phpMyAdmin ou terminal MySQL.
   - Execute o script [`loginseguro.sql`](./loginseguro.sql), que cria o banco `loginseguro` e a tabela `tab_usuarios` com um usuário de demonstração (`admin`).

2. **Configure a conexão:**
   - Copie `classes/Conexao.class.example.php` para `classes/Conexao.class.php`.
   - Informe host, banco, usuário e senha do seu ambiente local.
   - *Observação:* `classes/Conexao.class.php` está no `.gitignore` para proteger credenciais locais.

3. **Execute o servidor local:**
   ```bash
   php -S localhost:8000
   ```
   - Acesse `http://localhost:8000`.
   - Utilize `gerar-senha.php` caso queira gerar hashes para novos usuários de teste.

## Estrutura do Projeto

```text
login-seguro/
├── classes/
│   ├── Conexao.class.example.php # Modelo PDO (copie para Conexao.class.php)
│   └── Usuario.class.php         # Validação de credenciais com bcrypt
├── includes/
│   └── proteger.php              # Verificação de sessão para rotas protegidas
├── gerar-senha.php               # Gera hash bcrypt de exemplo
├── index.php                     # Página de login
├── loginseguro.sql               # Script SQL do banco loginseguro
├── logoff.php                    # Encerramento da sessão
├── painel.php                    # Área restrita autenticada
└── validar.php                   # Processamento do login
```

## Licença

Projeto desenvolvido para fins de estudo e portfólio.
