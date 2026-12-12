# Travaux Pratiques PHP & MySQL

Un seul dépôt, une branche par TP :

| Branche | TP | Contenu |
|---|---|---|
| `tp01-crud` | CRUD | PDO, requêtes préparées, recherche/tri |
| `tp02-captcha` | CAPTCHA | Image GD + `$_SESSION` |
| `tp03-chat` | Chat | Messages MySQL, actualisation auto |
| `tp04-formulaire` | Formulaire | `preg_match`, `filter_var`, XSS |
| `tp05-session` | Session | Login, `password_hash`, déconnexion |
| `tp06-upload` | Upload | `$_FILES`, MIME, renommage unique |

## Installation
1. Placer le dossier du TP dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Importer le fichier `database.sql` du TP dans phpMyAdmin (base `tp_php`).
3. Adapter les identifiants MySQL dans `db.php` si besoin.
4. Ouvrir `http://localhost/<dossier-du-tp>/`.
