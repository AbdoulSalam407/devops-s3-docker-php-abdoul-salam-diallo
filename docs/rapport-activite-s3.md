# Rapport — Activité S3 : Emballer et livrer
## Docker Desktop, conteneurisation PHP/Apache
### Abdoul Salam DIALLO — DevOps Semaine 3

---

## 1. Installation et validation de Docker Desktop

### Objectif
Installer Docker Desktop sous Windows avec le backend WSL 2 et valider le moteur Docker depuis PowerShell.

### Actions réalisées
- Vérification de WSL 2 avec `wsl --status` et `wsl --version`
- Installation de Docker Desktop avec le moteur WSL 2
- Validation de la CLI avec `docker version`, `docker info` et `docker run --rm hello-world`

### Preuve

![Docker Desktop opérationnel](../preuves/01-docker-windows.png)

**Résultat :** Le moteur Docker est opérationnel. La commande `docker version` affiche les parties Client et Server. Le conteneur `hello-world` démarre, affiche son message et est supprimé automatiquement grâce à `--rm`.

---

## 2. Prise en main de la CLI — Images et conteneurs

### Objectif
Manipuler les images, exécuter des conteneurs, publier un port et lire les journaux.

### Actions réalisées
- Téléchargement de l image `alpine:latest` avec `docker pull`
- Exécution d un conteneur interactif `mon_alpine` avec installation de curl
- Lancement de Nginx en mode détaché avec publication du port 8080
- Vérification des logs et de l inspection réseau

### Preuve

![Nginx dans le navigateur](../preuves/02-nginx-navigateur.png)

**Résultat :** `docker ps` montre le mapping `0.0.0.0:8080->80/tcp`. Le navigateur affiche la page d accueil Nginx sur `http://localhost:8080`.

**Interprétation :**
- L installation de curl dans `mon_alpine` ne modifie pas l image `alpine` car l image est immuable. Seule la couche modifiable du conteneur est affectée.
- `docker ps` liste les conteneurs actifs ; `docker ps -a` inclut les conteneurs arrêtés.
- Le port de gauche (8080) appartient à l hôte Windows ; le port de droite (80) est celui du service interne au conteneur.

---

## 3. Construction de l image PHP/Apache

### Objectif
Rédiger un Dockerfile, construire une image versionnée et tester l application dans le navigateur.

### Fichiers créés
- `index.php` — page principale affichant la version, le hostname et la date
- `health.php` — endpoint de santé retournant un JSON
- `info.php` — page d informations sur l application
- `.dockerignore` — exclusion des fichiers inutiles du contexte de build
- `Dockerfile` — description de l image basée sur `php:8.2-apache`

### Dockerfile

```dockerfile
# syntax=docker/dockerfile:1
FROM php:8.2-apache
LABEL org.opencontainers.image.title="tp-docker-php" \
      org.opencontainers.image.description="Application pédagogique PHP Apache"
WORKDIR /var/www/html
COPY index.php health.php info.php ./
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
  CMD curl -fsS http://localhost/health.php || exit 1
```

### Commandes exécutées

```powershell
docker build --pull -t mon-app-php:1.0.0 .
docker image ls mon-app-php
docker run -d --name serveur_php -p 8080:80 -e APP_VERSION=1.0.0 mon-app-php:1.0.0
docker ps
Invoke-RestMethod http://localhost:8080/health.php
```

### Preuve — Image construite

![Image mon-app-php 1.0.0](../preuves/02-image-1-0.png)

**Résultat :** L image `mon-app-php` avec le tag `1.0.0` est présente dans `docker image ls`.

### Preuve — Application dans le navigateur

![PHP Apache version 1.0.0](../preuves/03-php-apache-v1.png)

**Résultat :** Le navigateur affiche la page PHP avec **Version applicative : 1.0.0**, le nom du conteneur, la date serveur et la version PHP.

---

## 4. Mode développement avec bind mount

### Objectif
Comprendre la différence entre COPY et bind mount.

### Actions réalisées

```powershell
docker rm -f serveur_php
$Projet = (Get-Location).Path
docker run -d --name serveur_php_dev -p 8080:80 `
  --mount "type=bind,source=$Projet,target=/var/www/html" `
  -e APP_VERSION=dev php:8.2-apache
```

Modification du titre dans `index.php` → rafraîchissement du navigateur → modification visible sans rebuild.

### Comparaison COPY vs Bind mount

| Aspect | COPY dans l image | Bind mount |
|--------|------------------|------------|
| Usage | Livraison reproductible | Développement local |
| Modification | Nouveau build nécessaire | Visible immédiatement |
| Dépendance au poste | Faible | Forte |
| Contenu | Intégré et versionné | Fourni au démarrage par l hôte |

**Conclusion :** Le bind mount accélère le développement mais ne doit jamais être utilisé en production. Une image immuable construite avec COPY garantit la reproductibilité et la traçabilité.

---

## 5. Orchestration avec Docker Compose

### Objectif
Décrire et lancer le service avec Docker Compose, gérer les versions et effectuer un rollback.

### Fichier compose.yaml

```yaml
name: tp-php
services:
  web:
    image: mon-app-php:${APP_VERSION:-1.0.0}
    build:
      context: .
    ports:
      - "${APP_PORT:-8080}:80"
    environment:
      APP_VERSION: ${APP_VERSION:-1.0.0}
    restart: unless-stopped
```

### Déploiement version 1.1.0

```powershell
docker build -t mon-app-php:1.1.0 .
$env:APP_VERSION="1.1.0"
docker compose up -d --build
docker compose ps
Invoke-RestMethod http://localhost:8080/health.php
```

### Preuve — Version 1.1.0

![PHP Apache version 1.1.0](../preuves/03-version-1-1.png)

**Résultat :** Le navigateur affiche **Version applicative : 1.1.0** avec les modifications apportées à la page.

---

## 6. Rollback vers la version 1.0.0

### Objectif
Démontrer la capacité à revenir à une version stable en une commande.

### Commandes exécutées

```powershell
$env:APP_VERSION="1.0.0"
docker compose up -d
docker compose ps
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
```

### Preuve

![Rollback vers 1.0.0](../preuves/05-rollback.png)

**Résultat :** Le navigateur affiche à nouveau **Version applicative : 1.0.0** après le rollback.

**Leçon retenue :** Un rollback fiable référence une version précise par son tag. L utilisation de `latest` rendrait impossible l identification de la version réellement exécutée.

---

## 7. Publication sur Docker Hub

### Objectif
Versionner et publier les deux images dans un registre public.

### Commandes exécutées

```powershell
$DockerUser = "abdoulsalam407"
docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
docker login --username $DockerUser
docker push "$DockerUser/mon-app-php:1.0.0"
docker push "$DockerUser/mon-app-php:1.1.0"
docker logout
```

### Preuve

![Docker Hub — 2 tags publiés](../preuves/04-registre.png)

**Résultat :** Docker Hub affiche les deux tags `1.0.0` et `1.1.0` avec leur date de publication.

---

## 8. Nettoyage des ressources

```powershell
docker compose down
docker rm -f serveur_php serveur_php_dev 2>$null
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
docker image prune -f
docker system df
```

---

## 9. Réponses aux questions de réflexion

**Quel est le rôle de WSL 2 ?**
WSL 2 fournit un noyau Linux et l environnement d exécution utilisé par Docker Desktop pour les conteneurs Linux sous Windows. Sans WSL 2, Docker Desktop ne peut pas exécuter de conteneurs Linux.

**Image et conteneur : quelle différence ?**
L image est un modèle immuable contenant l application et ses dépendances. Le conteneur est une instance en cours d exécution de cette image, dotée d une couche modifiable et d un état. Une image est à un conteneur ce qu une classe est à un objet en programmation.

**Pourquoi `-p 8080:80` ?**
Le service Apache écoute sur le port 80 dans le conteneur. La publication `-p 8080:80` rend ce port accessible sur le port 8080 de Windows. Sans cette publication, le service ne serait pas accessible depuis le navigateur Windows.

**Pourquoi le bind mount accélère-t-il le développement ?**
Le conteneur lit directement les fichiers depuis le dossier Windows. Les modifications sont visibles immédiatement sans reconstruire l image ni redémarrer le conteneur.

**Pourquoi éviter un bind mount en livraison ?**
Le contenu dépendrait du poste ou du serveur hôte. Une image immuable construite avec COPY est plus reproductible, traçable et indépendante de l environnement hôte.

**Pourquoi conserver plusieurs tags ?**
Les tags explicites permettent d identifier précisément la version exécutée et de revenir à une version stable en cas de problème. Sans tags, il est impossible de distinguer les versions déployées.

---

## 10. Retour d expérience

Cette activité m a permis de comprendre concrètement ce que signifie emballer une application. Avant Docker, déployer une application PHP nécessitait d installer Apache, PHP et toutes leurs dépendances sur chaque serveur, avec le risque que les versions diffèrent d un environnement à l autre.

La notion qui m a le plus marqué est la différence entre COPY et bind mount. Avec COPY, le fichier est intégré dans l image au moment du build : l image est autonome et reproductible. Avec le bind mount, le conteneur lit les fichiers directement depuis le poste Windows : idéal pour développer, mais inutilisable en production car le contenu dépend du poste hôte.

La gestion des versions par tags m a aussi appris l importance du rollback. Revenir à la version 1.0.0 depuis 1.1.0 s est fait en une commande grâce aux tags explicites. Sans tags, il serait impossible d identifier quelle version tourne en production.

Ce que je retiens : une image Docker est un artefact versionné et immuable. C est le même principe que git commit pour le code, appliqué à l environnement d exécution. C est ce qui rend le pipeline CI/CD vraiment fiable de bout en bout.

---

## 11. Récapitulatif des preuves

| Fichier | Contenu |
|---------|---------|
| `01-docker-windows.png` | `docker version` + message `hello-world` |
| `02-nginx-navigateur.png` | `docker ps` + page Nginx dans le navigateur |
| `02-image-1-0.png` | `docker image ls` avec tag `1.0.0` |
| `03-php-apache-v1.png` | Navigateur — Version applicative 1.0.0 |
| `03-version-1-1.png` | Navigateur — Version applicative 1.1.0 |
| `04-registre.png` | Docker Hub — 2 tags publiés |
| `05-rollback.png` | Navigateur — Version 1.0.0 après rollback |

---

*Rapport rédigé par Abdoul Salam DIALLO — DevOps S3 — D-CLIC / OIF 2026*
