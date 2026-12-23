# Warafoot

Site du club de football Warafoot : actualités, matchs, équipe, galerie, boutique et espace d'administration (`/admin/login`).

- Laravel 10, PHP 8.1 ou plus, MySQL/MariaDB
- Les photos envoyées depuis l'administration sont dans `storage/app/public`. Elles ne sont pas dans Git : les copier depuis la sauvegarde.

## Démarrer en local

```bash
composer install
cp .env.example .env
php artisan key:generate
# créer la base, importer la sauvegarde SQL et renseigner DB_* dans .env
php artisan serve
```

En production, garder `APP_DEBUG=false` et ne jamais déposer d'archive ou de sauvegarde dans le dossier du site.
