# GestRH — Gestion des ressources humaines

Application web de gestion du personnel : effectifs, départements, plannings, congés, présences et certificats de travail. Interface en français, pensée pour un service RH qui l'utilise tous les jours.

**Stack :** Laravel 12 · PHP 8.2+ · MySQL 8 · Blade + CSS maison (aucune compilation front requise) · DomPDF pour les certificats.

---

## Démarrage rapide (Docker)

Prérequis : Docker et Docker Compose.

```bash
docker compose up --build
```

C'est tout. Le conteneur attend MySQL, lance les migrations, injecte les données de démonstration, puis sert l'application sur :

**http://localhost:8000**

Le premier démarrage prend une à deux minutes (téléchargement de l'image MySQL et installation des dépendances PHP). Les démarrages suivants sont immédiats.

Pour repartir de zéro (base vide + données de démo) :

```bash
docker compose down -v
docker compose up --build
```

## Installation locale (sans Docker)

Prérequis : PHP 8.2 ou plus, Composer, MySQL 8 (ou MariaDB 10.6+).

```bash
# 1. Dépendances
composer install

# 2. Configuration
cp .env.example .env
php artisan key:generate

# 3. Base de données
mysql -u root -p -e "CREATE DATABASE gestion_rh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
# puis renseignez DB_DATABASE, DB_USERNAME et DB_PASSWORD dans .env

# 4. Schéma + données de démonstration
php artisan migrate --seed

# 5. Lien pour les photos d'employés
php artisan storage:link

# 6. Lancement
php artisan serve
```

L'application répond alors sur http://localhost:8000.

---

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
| --- | --- | --- |
| Administrateur (tous les droits) | `admin@gestrh.test` | `password` |
| Manager RH (consultation + congés, plannings, présences) | `manager@gestrh.test` | `password` |

> Ces comptes sont créés par `database/seeders/UserSeeder.php`. Changez le mot de passe avant toute utilisation réelle.

## Données de démonstration

`php artisan migrate --seed` charge une société fictive complète : 8 départements, 27 employés (23 actifs, 3 inactifs, 1 suspendu), deux semaines de plannings en 3x8, huit demandes de congés, un mois de pointages et trois certificats déjà émis. Tout est relatif à la date du jour : le tableau de bord est vivant dès le premier lancement.

---

## Tour des modules

### Tableau de bord
Effectif total, actifs / inactifs / suspendus, employés en congé aujourd'hui, présents du jour, demandes à traiter, effectif par département, répartition des contrats, prochains shifts et dernières embauches.

### Employés
Liste paginée avec recherche (nom, matricule, poste, e-mail) et filtres (département, statut, contrat). Fiche complète : état civil, contrat, salaire, ancienneté, solde de congés, historique des congés, derniers pointages, prochains shifts et certificats. Création et modification avec photo (JPG/PNG/WebP, 2 Mo max) et validation serveur.

### Départements
Création, modification, suppression (bloquée si des employés y sont rattachés). Effectif total et actifs par service, responsable, code court.

### Plannings
Planning hebdomadaire : une ligne par employé, une colonne par jour, navigation semaine précédente / suivante, filtres département et employé. Types de shift : Matin, Après-midi, Nuit (autorisé à cheval sur minuit, ex. 22:00 → 06:00), Repos. Un seul shift par employé et par jour : réenregistrer un créneau remplace l'ancien.

### Congés
Demandes avec type (congé annuel, maladie, sans solde, maternité, exceptionnel), calcul automatique du nombre de jours, motif. Approbation ou refus avec commentaire RH, traçabilité (qui a décidé, quand). Solde annuel par employé : droit, pris, en attente, restant.

### Présences
Pointage rapide du jour (arrivée / départ en un clic, retard détecté après 09h15), saisie manuelle pour corriger un oubli, vue mensuelle filtrable par employé et statut, totaux du mois (présences, retards, absences, congés) et heures travaillées calculées.

### Certificats de travail
Génération d'un certificat pour un employé choisi, avec numéro de référence (`CERT-2026-0001`), objet de la demande, aperçu imprimable et **téléchargement PDF** (DomPDF). Le document reprend les coordonnées de la société, l'identité de l'employé, son poste, son contrat et sa date d'embauche, avec la mention adaptée à son statut (en poste, suspendu, sorti).

### Rôles
- **Administrateur** : tout, y compris la création/modification/suppression des employés et des départements.
- **Manager RH** : consultation, plannings, congés (approbation/refus), présences, certificats.

---

## Personnalisation

Les informations de la société imprimées sur les certificats et dans l'en-tête sont dans `config/company.php` (surchargeables par des variables `COMPANY_*` dans `.env`) : nom, forme juridique, adresse, ville, ICE, RC, CNSS, responsable RH.

La charte graphique tient dans un seul fichier : `public/css/app.css` (variables CSS en haut du fichier).

## Organisation du code

```
app/
  Http/Controllers/     Dashboard, Employee, Department, Shift, LeaveRequest, Attendance, Certificate, Auth
  Http/Middleware/      EnsureUserHasRole (alias `role`)
  Models/               Employee, Department, Shift, LeaveRequest, Attendance, Certificate, User
database/
  migrations/           Départements, employés, shifts, congés, présences, certificats, rôle utilisateur
  seeders/              Données de démonstration (idempotentes : réexécutables sans doublons)
resources/views/
  layouts/              Gabarit admin (sidebar) et gabarit de connexion
  employees/ departments/ shifts/ leaves/ attendances/ certificates/
public/css/app.css      Feuille de style unique
docker/entrypoint.sh    Attente MySQL, migrations, seed, démarrage Apache
```

## Vérifications effectuées

L'application a été installée, migrée et testée sur PHP 8.3 + MySQL 8.0.36 : connexion, création et modification d'employé (avec photo), validation serveur, création de département, création de shift de nuit, refus puis approbation de congé, pointage arrivée/départ, génération de certificat et téléchargement du PDF, contrôle d'accès par rôle (403 pour un manager sur la création d'employé), affichage desktop et mobile (390 px).

## Bon à savoir

- GitHub Pages ne peut pas exécuter PHP : il n'y a pas de démo en ligne, le dépôt est le livrable. L'application se lance avec Docker ou en local comme indiqué plus haut.
- Les congés sont comptés en jours calendaires, bornes incluses.
- Les données de démonstration sont fictives ; les noms, salaires et coordonnées de la société sont à remplacer.
