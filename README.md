# Prediction market (simple version)
Import `db_project.sql` in phpMyAdmin, then open `http://localhost/DB-Management-Simple/index.php`.
Log in with `alice@demo.test` (user), or `admin`, `moderator`, `ads`, `analyst` `@demo.test` (staff). The demo admin password is `password`; other staff roles still log in with email only.

## Mot de passe des administrateurs
Le mot de passe d'un compte `ADMIN` est hache avec `password_hash()` puis stocke dans `staff.PASSWORD_HASH`. La colonne est un `VARCHAR(255)` pour pouvoir accueillir les formats et longueurs de hash produits par PHP (`PASSWORD_DEFAULT`). La connexion admin le verifie avec `password_verify()`. Les autres roles conservent la connexion par email.

Pour une base existante, ajouter la colonne une seule fois dans phpMyAdmin :

```sql
ALTER TABLE staff ADD COLUMN PASSWORD_HASH VARCHAR(255) NULL;
```

Il faut ensuite initialiser le mot de passe des comptes admin deja presents, car leur hash sera `NULL`. Generer un hash avec PHP :

```php
echo password_hash('votre-mot-de-passe', PASSWORD_DEFAULT);
```

Copier le hash affiche (jamais le mot de passe en clair) dans cette requete SQL, en adaptant l'email :

```sql
UPDATE staff
SET PASSWORD_HASH = 'COLLER_ICI_LE_HASH'
WHERE EMAIL = 'admin@demo.test' AND ROLE = 'ADMIN';
```

Pour une nouvelle installation, la colonne et un hash de demonstration sont deja inclus dans `db_project.sql`. Remplacez le mot de passe de demonstration avant d'utiliser l'application en production.

## Par ou commencer pour lire le code
1. `db_project.sql` : les 9 tables et les donnees de demo
2. `db_connection.php` puis `menu.php` : inclus dans les pages
3. `index.php` : lecture simple (SELECT + while + echo)
4. `register.php`, `propose_event.php` : formulaire + INSERT
5. `review_events.php` : protection par role + UPDATE
6. `place_bet.php`, `resolve_event.php` : les deux transactions
7. `dashboard.php` : GROUP BY et jointures

Cycle d'un event : PENDING -> OPEN ou REJECTED ; OPEN -> RESOLVED.
Cycle d'un pari : OPEN -> WON, LOST ou REFUNDED.
Cote = total mise / mise sur ce choix. Gain = mise x cote finale.
