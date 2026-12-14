# Site ITS - Intelligent Technology Solution

## Installation (WAMP)
1. Copier le dossier dans `C:\wamp64\www\its-site`.
2. Créer la base `its_site` dans phpMyAdmin. Adapter les identifiants dans `config/db.php` si nécessaire.
3. Ouvrir `http://localhost/its-site/install.php` une fois.
4. Se connecter avec le compte initial **ITS / 1234**, puis changer immédiatement le mot de passe depuis **Mon compte**.
5. Supprimer `install.php` du serveur après l'installation.

## Accès admin
- Adresse : `http://localhost/its-site/admin/login.php`
- Changer le nom d'utilisateur et le mot de passe depuis le menu **Mon compte**.
- En cas de perte d'accès, réinitialiser le compte directement dans la base de données. Aucun script public de réinitialisation n'est fourni.
