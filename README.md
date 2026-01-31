Développé par : Mohamed Bouyabri 
Dans le cadre du cours de : M. Antoine Grea


E-PERMIS – Architecture DevOps & Déploiement Micro-Services
📝 Description du Projet

E-PERMIS est une application web de gestion des permis de conduire et des infractions routières.
Le projet a été réalisé dans le cadre d’un projet DevOps encadré par M. Antoine Grea.

L’objectif principal du projet n’est pas seulement le développement de l’application, mais surtout la mise en place d’une infrastructure professionnelle, basée sur des micro-services conteneurisés, un reverse proxy, un accès HTTPS public sécurisé, et une orchestration Kubernetes.


Technologies Utilisées

Ce projet s’appuie sur les technologies suivantes :

PHP 8.2 – Backend & Frontend

Apache – Serveur web

MySQL 8 – Base de données relationnelle

Docker & Docker Compose – Conteneurisation

Caddy – Reverse proxy (privé & public)

Cloudflare Tunnel – Accès public sécurisé HTTPS

PhpMyAdmin – Administration de la base de données

Dockge – Dashboard de gestion Docker

Kubernetes (Minikube) – Orchestration des conteneurs


🤖 Fonctionnalités Principales
👤 Côté Citoyen (Frontend)

Création de compte

Connexion utilisateur

Consultation des infractions

Consultation des points du permis

Envoi de réclamations

Notifications automatiques par email

🛠️ Côté Administration (Backend)

Connexion administrateur

Tableau de bord

Gestion des infractions

Gestion des points

Gestion des réclamations

Interaction avec la base de données MySQL

⚙️ Infrastructure

Architecture Frontend / Backend / Database séparée

Reverse proxy unique avec Caddy

Accès HTTPS public via Cloudflare Tunnel

Persistance des données avec volumes Docker

Supervision via Dockge

Déploiement Kubernetes fonctionnel

Installation et Démarrage
📋 Prérequis

Docker Desktop (mode Linux containers)

Docker Compose

Git

(Optionnel) Minikube & kubectl

📥 Cloner le projet
git clone https://github.com/TON-USERNAME/E-PERMIS.git
cd E-PERMIS
Lancer l’infrastructure Docker
docker compose up -d --build


Vérifier que tous les services sont actifs :

docker ps

Accès aux Services
Service   	URL
Frontend	http://localhost

Backend	        http://localhost/api

PhpMyAdmin	http://localhost:8081

Dockge	        http://localhost:5001

Accès Public HTTPS (Cloudflare)

Le projet est rendu accessible publiquement via Cloudflare Tunnel (Quick Tunnel).

Exemple de lien généré :
https://sri-avoiding-recommendations-glass.trycloudflare.com/
Le lien change à chaque exécution et nécessite que la commande cloudflared reste active.

(capture d'écraaaaaaaaaaaaaaaaan)

Kubernetes (Minikube)

Une version Kubernetes du projet est également fournie.

Démarrage :
minikube start
kubectl apply -f kubernetes/
minikube service caddy-service


Services Kubernetes :

Frontend Deployment + Service

Backend Deployment + Service

MySQL Deployment + Service

Caddy Deployment + ConfigMap


Problèmes Rencontrés & Solutions
❌ Erreur Cloudflare Tunnel – connection refused vers localhost

Problème :
Lors de la mise en place d’un Cloudflare Quick Tunnel, l’accès au projet via l’URL générée (*.trycloudflare.com) retournait une erreur 502 Bad Gateway avec le message suivant :

Unable to reach the origin service: dial tcp [::1]:80: connect: connection refused

Cause :
Le tunnel Cloudflare (cloudflared) était exécuté dans un conteneur Docker Linux.
Dans ce contexte, l’adresse localhost fait référence au conteneur lui-même, et non à la machine hôte (Windows).
Ainsi, cloudflared tentait de se connecter à un service inexistant à l’intérieur du conteneur, d’où le refus de connexion.

Solution :
Sur Windows avec Docker Desktop, il est nécessaire d’utiliser l’adresse spéciale suivante pour accéder à l’hôte depuis un conteneur :

host.docker.internal

La commande correcte devient donc :
docker run --rm cloudflare/cloudflared tunnel --url http://host.docker.internal:80

Cette solution permet à Cloudflare Tunnel d’atteindre correctement le reverse proxy Caddy, exposé sur le port 80 de la machine hôte.

Résultat :

L’URL Cloudflare générée est accessible en HTTPS

Le frontend (/) et le backend (/api) fonctionnent correctement

L’architecture Docker + Caddy + Cloudflare est validée


 Captures d’écran

Cette section présente des preuves visuelles du bon fonctionnement de l’infrastructure déployée.

---

### 🖥️ Frontend – Accès local via Caddy
Le frontend est accessible via le reverse proxy Caddy sur le port 80.

![Frontend Local](docs/screenshots/frontend-local.png)

---

### ⚙️ Backend – Accès via `/api`
Le backend est accessible via le chemin `/api`, avec chargement correct des ressources (CSS).

![Backend Local](docs/screenshots/backend-local.png)

---

### 🗄️ Base de données – PhpMyAdmin
La base de données `appdb` est bien créée avec les tables importées depuis le fichier SQL, confirmant la persistance des données.

![PhpMyAdmin](docs/screenshots/phpmyadmin-db.png)

---

### 🌐 Accès public HTTPS – Cloudflare Tunnel
Le projet est accessible publiquement via un tunnel Cloudflare sécurisé (Quick Tunnel).

![Cloudflare Tunnel](docs/screenshots/cloudflare-tunnel.png)


Transparence IA & Méthodologie de Travail

Ce projet a été réalisé majoritairement de manière autonome, avec une réflexion personnelle sur l’architecture et les choix techniques.

Répartition du travail

≈ 70 % du projet

Conception de l’architecture globale

Mise en place de Docker et Docker Compose

Séparation Frontend / Backend / Base de données

Configuration de Caddy (reverse proxy privé et public)

Intégration de Cloudflare Tunnel

Mise en place de Dockge

Déploiement Kubernetes avec Minikube

Tests, débogage et validation de l’infrastructure

≈ 30 % avec assistance IA

Vérification de certaines configurations Docker/Kubernetes

Aide au débogage d’erreurs complexes

Clarification de concepts DevOps

Amélioration et structuration du README

Outils utilisés
Outil			Rôle
ChatGPT			Assistance technique, clarification des concepts, aide au débogage
Tests manuels		Validation du fonctionnement réel des services
Recherche personnelle	Documentation officielle, essais/erreurs

L’IA a été utilisée comme outil d’aide et de validation, et non comme solution automatique.
Toutes les décisions finales, implémentations et tests ont été réalisés manuellement.




Compétences Acquises

Architecture micro-services

Docker & Docker Compose avancé

Reverse proxy (Caddy)

Accès HTTPS sécurisé

Orchestration Kubernetes

Débogage d’infrastructures complexes

Documentation professionnelle DevOps

 Limites & Axes d’amélioration

- **Pages `login.php` / `register.php` côté Frontend** :  
  Certaines pages du frontend utilisent des chemins relatifs et un `require_once` pointant vers des fichiers du backend, ce qui peut provoquer des erreurs selon le mode d’exécution (Docker/Kubernetes).  
  **Impact** : l’infrastructure fonctionne, mais ces pages nécessitent une adaptation applicative (séparation stricte des dépendances backend).

- **Cloudflare Quick Tunnel** :  
  Le lien public généré en `*.trycloudflare.com` est **temporaire** et change à chaque exécution.  
  Pour une mise en production réelle, il faudrait utiliser un **Named Tunnel** avec un nom de domaine.



Conclusion

Ce projet démontre la mise en place complète d’une infrastructure DevOps professionnelle, incluant :

Conteneurisation

Reverse proxy

Sécurité HTTPS

Supervision

Orchestration Kubernetes

Il constitue une base solide pour un déploiement réel en production.
