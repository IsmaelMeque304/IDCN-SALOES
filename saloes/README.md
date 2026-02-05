# Salões - Guia de Utilização

Este projeto usa Laravel com Docker (PHP + Nginx + MySQL + Node/Vite).

## Pré‑requisitos

- Docker Desktop instalado e em execução
- Portas livres:
  - `8000` (app)
  - `5173` (Vite)

## Rodar o projeto (passo a passo)

1) Garantir que o dump exista na raiz:
- `portal_saloes.sql`

2) Build das imagens:
```powershell
docker compose build --no-cache
```

3) Subir os containers:
```powershell
docker compose up
```

4) Rodar migrations (apenas se necessário):
```powershell
docker compose exec app php artisan migrate
```

## Acessos

- App: `http://localhost:8000`
- Vite: `http://localhost:5173`

## Importação automática do banco

Se `portal_saloes.sql` estiver na raiz, o Docker importa automaticamente os dados
**somente** quando o banco estiver vazio.

## Comandos úteis

Parar:
```powershell
docker compose down
```

Remover volumes (apaga o banco):
```powershell
docker compose down -v
```

Logs:
```powershell
docker compose logs -f
```

## Documentação completa

Veja `DOCKER.md` para detalhes adicionais.
