# Guide d'installation (Windows avec XAMPP/WAMP)

Ce guide explique comment installer et lancer le projet **CDiscussion** sur Windows en utilisant **XAMPP** ou **WAMP** pour la base de données MySQL.

## Prérequis

1.  **XAMPP** ou **WAMP** installé et lancé (avec le service **MySQL** démarré).
2.  **Composer** installé : [Télécharger Composer](https://getcomposer.org/download/)
3.  **Node.js** (LTS) installé : [Télécharger Node.js](https://nodejs.org/)
4.  **Git** installé : [Télécharger Git](https://git-scm.com/download/win)

## Étape 1 : Préparation de la Base de Données

1.  Ouvrez **phpMyAdmin** (généralement accessible via `http://localhost/phpmyadmin`).
2.  Cliquez sur l'onglet **"Bases de données"**.
3.  Créez une nouvelle base de données nommée : `cdiscussion` (ou le nom de votre choix).
4.  Assurez-vous que l'interclassement est défini sur `utf8mb4_unicode_ci` (recommandé).

## Étape 2 : Installation du Projet

Ouvrez votre terminal (PowerShell, Command Prompt ou Git Bash) et naviguez vers le dossier où vous souhaitez installer le projet.

1.  **Cloner le projet**

    ```bash
    git clone <URL_DU_REPO>
    cd cdiscussion-refonte/cdiscussion-app
    ```

2.  **Installer les dépendances PHP**

    ```bash
    composer install
    ```

3.  **Configurer l'environnement**

    Copiez le fichier de configuration d'exemple :

    ```bash
    copy .env.example .env
    ```

4.  **Configurer la connexion à la base de données**

    Ouvrez le fichier `.env` avec un éditeur de texte (Bloc-notes, VS Code, etc.) et modifiez les lignes suivantes pour correspondre à votre configuration XAMPP/WAMP :

    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=cdiscussion
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    *(Note : Par défaut sur XAMPP/WAMP, le nom d'utilisateur est `root` et le mot de passe est vide. Si vous avez défini un mot de passe pour MySQL, inscrivez-le après `DB_PASSWORD=`)*.

5.  **Générer la clé d'application**

    ```bash
    php artisan key:generate
    ```

6.  **Créer les tables (Migrations)**

    ```bash
    php artisan migrate
    ```

7.  **Installer les dépendances Frontend**

    ```bash
    npm install
    ```

## Étape 3 : Lancement du Projet

Vous aurez besoin de deux terminaux ouverts pour lancer le projet complètement.

**Dans le premier terminal (Serveur Web) :**
```bash
php artisan serve
```
Le site sera accessible à l'adresse : [http://127.0.0.1:8000](http://127.0.0.1:8000)

**Dans le second terminal (Compilation des assets en temps réel) :**
```bash
npm run dev
```

## Résolution de problèmes courants

-   **Erreur "could not find driver"** : Assurez-vous que les extensions `pdo_mysql` et `fileinfo` sont activées dans votre configuration PHP (`php.ini` accessible via le panneau de contrôle XAMPP/WAMP).
-   **Erreur de base de données** : Vérifiez que le service MySQL est bien "Vert" (démarré) dans XAMPP/WAMP et que les identifiants dans le fichier `.env` sont corrects.
