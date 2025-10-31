 Gestion des Candidats - Laravel

1️⃣ Prérequis

- PHP >= 8.0  
- Composer  
- Node.js & npm  
- MySQL (ou autre base de données compatible)


2️⃣ Installation rapide

```bash
git clone https://github.com/ZANNOU199/gestion-candidats.git
cd gestion-candidats

# Copier le fichier d'environnement
cp .env.example .env

# Installer les dépendances
composer install
npm install
npm run dev

# Générer la clé
php artisan key:generate

# Créer les tables
php artisan migrate
````

> 🔧 **Modifier `.env`** pour renseigner la base de données :
> `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

3️⃣ Lancer le serveur

```bash
php artisan serve
```

Le projet sera accessible sur : [http://127.0.0.1:8000](http://127.0.0.1:8000)


4️⃣ Fonctionnalités principales

* Ajouter / gérer les candidats
* Gérer les auto-écoles, sessions, centres
* Gestion des examinateurs et jurys
* Auto-remplissage des infos candidat depuis la table `users`
* Gestion des candidats
* Interface d’administration simple








