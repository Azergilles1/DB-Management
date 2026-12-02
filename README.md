# Prediction market (simple version)
Import `db_project.sql` in phpMyAdmin, then open `http://localhost/DB-Management-Simple/index.php`.
Log in with an email only: `alice@demo.test` (user), or `admin`, `moderator`, `ads`, `analyst` `@demo.test` (staff).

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
