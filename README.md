# TP Docker PHP — Abdoul Salam DIALLO

Application PHP/Apache conteneurisée avec Docker.

## Prérequis
- Docker Desktop installé avec WSL 2
- PowerShell

## Lancer l application

```powershell
Copy-Item .env.example .env
docker compose up -d --build
