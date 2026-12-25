# Procédure de déploiement — TP Docker PHP/Apache
## Abdoul Salam DIALLO

---

## Prérequis

- Docker Desktop installé et démarré (moteur WSL 2 actif)
- PowerShell ouvert dans le dossier du projet
- Fichier `.env` présent (copié depuis `.env.example`)

---

## 1. Première installation

```powershell
# Se placer dans le dossier du projet
Set-Location "C:\Users\DELL\Desktop\devops\devops-s3\docker-tp-php"

# Copier le fichier de configuration
Copy-Item .env.example .env

# Vérifier la configuration résolue
docker compose config

# Construire et lancer le service
docker compose up -d --build

# Vérifier que le service est actif
docker compose ps

# Vérifier l endpoint de santé
Invoke-RestMethod http://localhost:8080/health.php
```

Ouvrir dans le navigateur : `http://localhost:8080`

---

## 2. Lancer la version 1.0.0

```powershell
$env:APP_VERSION="1.0.0"
docker compose up -d
docker compose ps
```

Vérification :
```powershell
Invoke-RestMethod http://localhost:8080/health.php
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
```

La page doit afficher : **Version applicative : 1.0.0**

---

## 3. Mettre à jour vers la version 1.1.0

```powershell
# Construire la nouvelle image
docker build -t mon-app-php:1.1.0 .

# Déployer la version 1.1.0
$env:APP_VERSION="1.1.0"
docker compose up -d --build

# Vérifier
docker compose ps
Invoke-RestMethod http://localhost:8080/health.php
```

La page doit afficher : **Version applicative : 1.1.0**

---

## 4. Rollback vers la version 1.0.0

```powershell
# Revenir à la version 1.0.0
$env:APP_VERSION="1.0.0"
docker compose up -d

# Vérifier
docker compose ps
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
```

La page doit afficher : **Version applicative : 1.0.0**

> Un rollback fiable référence une version précise par son tag.
> Ne jamais utiliser `latest` comme version de production.

---

## 5. Diagnostic

```powershell
# Voir l état des services
docker compose ps

# Voir les logs en temps réel
docker compose logs -f web

# Voir les 30 dernières lignes de logs
docker compose logs --tail 30 web

# Inspecter l état du healthcheck
docker inspect serveur_php --format "{{json .State.Health}}"

# Voir les ports exposés
docker port serveur_php

# Exécuter une commande dans le conteneur
docker exec serveur_php php -v
docker exec serveur_php ls -la /var/www/html
```

---

## 6. Endpoints disponibles

| URL | Description |
|-----|-------------|
| `http://localhost:8080/` | Page principale de l application |
| `http://localhost:8080/info.php` | Informations sur l application |
| `http://localhost:8080/health.php` | Endpoint de santé (retourne JSON) |

---

## 7. Nettoyage

```powershell
# Arrêter et supprimer les conteneurs de la stack
docker compose down

# Supprimer les conteneurs résiduels
docker rm -f serveur_php serveur_php_dev 2>$null

# Supprimer les images du projet
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0

# Supprimer les images non utilisées
docker image prune -f

# Vérifier l espace disque Docker
docker system df
```

> Ne jamais lancer `docker system prune -a` sur un poste partagé
> sans vérifier les ressources concernées au préalable.

---

## 8. Publier les images sur Docker Hub

```powershell
$DockerUser = "abdoulsalam407"

# Tagger les images
docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"

# Se connecter (saisie interactive du mot de passe)
docker login --username $DockerUser

# Pousser les images
docker push "$DockerUser/mon-app-php:1.0.0"
docker push "$DockerUser/mon-app-php:1.1.0"

# Se déconnecter
docker logout
```

> Ne jamais écrire le mot de passe ou le token dans un fichier
> versionné, un Dockerfile ou une capture d écran.

---

## 9. Aide au dépannage

| Problème | Solution |
|----------|----------|
| Docker Desktop ne démarre pas | Vérifier `wsl --status`, `wsl --update`, redémarrer Windows |
| `Cannot connect to the Docker daemon` | Démarrer Docker Desktop, vérifier `docker context ls` |
| `Port is already allocated` | Arrêter le conteneur concerné ou changer le port dans `.env` |
| Healthcheck en échec | Consulter `docker logs` et `docker inspect`, tester `curl` dans le conteneur |
| Bind mount vide | Vérifier `Get-Location` et le chemin absolu dans `--mount` |
| Push refusé | Vérifier le nom d utilisateur, le tag et l authentification Docker Hub |
