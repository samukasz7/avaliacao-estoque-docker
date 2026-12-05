# Avaliação Estoque Docker

Projeto de controle de estoque de equipamentos de TI feito com PHP e MySQL, utilizando Docker para executar o sistema

## Como executar o projeto

1. Instalar e abrir o Docker Desktop
2. Abrir a pasta do projeto no VS Code
3. Abrir o terminal dentro da pasta
4. Executar o comando para iniciar os contêineres

```bash
docker compose up -d --build
```

5. Conferir se os conteineres estão funcionando

```bash
docker compose ps
```

6. Abrir o navegador e acessar

http://localhost:8080

## Sobre o projeto

O sistema permite cadastrar equipamentos, informar o patrimonio, laboratório e quantidade

O banco de dados MySQL é criado automaticamente pelo Docker na primeira inicialização

## Tecnologias utilizadas

- PHP 8.2
- MySQL 8.0
- Docker
- Docker Compose
- HTML e CSS

## Arquivos principais

- index.php: página do sistema
- config.php: conexão com o banco de dados
- banco.sql: criação da tabela e dados iniciais
- Dockerfile: configuração da imagem PHP
- docker-compose.yml: configuração dos contêineres

## Para parar o projeto

```bash
docker compose down
```
