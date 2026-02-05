# Rodar o Projeto com Docker

Este guia mostra como subir o projeto usando Docker, com PHP, Nginx, MySQL e Vite.

## Pré‑requisitos

- Docker Desktop instalado e em execução
- Portas livres:
  - `8000` (app)
  - `5173` (Vite)

## Subir o projeto

1) Build das imagens:
```powershell
docker compose build --no-cache
```

2) Subir os containers:
```powershell
docker compose up
```

3) Rodar migrations:
```powershell
docker compose exec app php artisan migrate
```

## Acessos

- App: `http://localhost:8000`
- Vite: `http://localhost:5173`

## Observações importantes

- O MySQL do container **não** expõe a porta `3306` para evitar conflito com o MySQL local.
- A aplicação conecta no MySQL interno via host `db`.
- O `composer install` roda automaticamente no primeiro boot do container `app`.
- Se o arquivo `portal_saloes.sql` existir na raiz do projeto, o Docker importa automaticamente os dados **apenas** quando o banco estiver vazio.

## Comandos úteis

Parar:
```powershell
docker compose down
```

Limpar volumes (apaga o banco):
```powershell
docker compose down -v
```

Ver logs:
```powershell
docker compose logs -f
```

## Se algo falhar

1) Rebuild completo:
```powershell
docker compose build --no-cache
docker compose up
```

2) Recriar banco:
```powershell
docker compose down -v
docker compose up
docker compose exec app php artisan migrate
```

## Importação automática de dados

O Docker detecta o arquivo `portal_saloes.sql` na raiz e importa para o banco **somente** se não existirem tabelas.
Isso garante que qualquer máquina nova já suba com os dados reais, sem sobrescrever bancos existentes.
