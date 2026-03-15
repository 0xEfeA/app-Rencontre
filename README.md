# App Rencontre

## Contexte

App Rencontre est une application web de rencontre.

Le projet à été réalisé dans un cadre universitaire.
Il sert a mettre en pratique la conception d'une application complete avec Symfony.

L'application permet à des utilisateurs de créer un compte, remplir un profil et échanger avec d'autres personnes.

## Fonctions principales

- inscription avec vérification du compte
- création et modification du profil
- ajout de photo de profil et de photos de galerie
- decouverte de profils
- recherche de profils
- likes et matchs
- messagerie entre utilisateurs
- blocage d'un utilisateur
- signalement d'un utilisateur
- moderation des inscriptions et des signalements
- notifications
- réinitialisation du mot de passe

## Technologies

- PHP 8.2
- Symfony 7.4
- Doctrine ORM
- Twig
- Bootstrap
- MySQL

## Lancer le projet en local

1. Installer les dependances

```bash
composer install
```

2. Configurer les variables d'environnement

Le projet utilise `.env`, `.env.dev` et `.env.test`.
Il faut verifier en particulier la configuration de la base de donnees et du mailer.

3. Creer la base et appliquer les migrations

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

4. Lancer le serveur local

```bash
symfony server:start
```

Si la commande `symfony` n'est pas disponible, il faut utiliser un serveur web local compatible avec Symfony.

## Tests

Pour lancer les tests :

```bash
php bin/phpunit
```

## Structure simple du projet

- `src/` : logique metier, controleurs, entites, formulaires, repositories
- `templates/` : vues Twig
- `config/` : configuration Symfony
- `migrations/` : migrations Doctrine
- `public/` : point d'entree et fichiers publics
- `tests/` : tests automatises

## Remarques

- les fichiers uploades sont stockes dans `public/uploads/`
- certaines fonctions dependent d'une configuration correcte des mails et de la base de donnees

