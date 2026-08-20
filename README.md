# IQAN Academy - Site Web

Site web dynamique pour **IQAN Academy**, jardin d'enfants et maternelle située au Sénégal.

## Fonctionnalités

### Site public
- **Page d'accueil** : Hero, statistiques, présentation, programmes, galerie, témoignages, actualités
- **À propos** : Histoire, valeurs, mission, installations, équipe pédagogique
- **Programmes** : Crèche, Petite/Moyenne/Grande section avec tarifs
- **Galerie photos** : Filtres par catégorie, lightbox
- **Actualités** : Blog avec articles détaillés
- **Contact** : Formulaire + carte Google Maps
- **Inscription en ligne** : Formulaire complet pour les parents

### Administration
- Tableau de bord avec statistiques
- Gestion des actualités (CRUD)
- Gestion de la galerie photos
- Consultation des messages de contact
- Gestion des demandes d'inscription

## Prérequis

- WAMP (Apache + MySQL + PHP 7.4+)
- Navigateur web moderne

## Installation

1. Placez le dossier `iqan` dans `C:\wamp64\www\sites\`
2. Démarrez WAMP (icône verte)
3. Ouvrez `http://localhost/sites/iqan/install.php`
4. Cliquez sur **Installer maintenant**

## Accès

| Service | URL |
|---------|-----|
| Site public | http://localhost/sites/iqan/ |
| Administration | http://localhost/sites/iqan/admin/ |

**Identifiants admin :**
- Utilisateur : `admin`
- Mot de passe : `password`

## Structure du projet

```
iqan/
├── index.php              # Page d'accueil
├── about.php              # À propos
├── programs.php           # Programmes
├── gallery.php            # Galerie
├── news.php               # Actualités
├── news-detail.php        # Détail article
├── contact.php            # Contact
├── admissions.php         # Inscription
├── install.php            # Installation BDD
├── config/
│   └── database.php       # Configuration
├── includes/
│   ├── header.php         # En-tête
│   └── footer.php         # Pied de page
├── admin/                 # Panneau d'administration
├── assets/
│   ├── css/               # Styles
│   └── js/                # Scripts
└── database/
    └── schema.sql         # Schéma BDD
```

## Technologies

- PHP 7.4+ (backend dynamique)
- MySQL (base de données)
- HTML5 / CSS3 (design responsive)
- JavaScript (interactions)
- Font Awesome (icônes)
- Google Fonts (Nunito, Playfair Display)

## Personnalisation

Modifiez `config/database.php` pour changer :
- Nom du site, email, téléphone, adresse
- Identifiants de connexion MySQL

Les images utilisent des URLs Unsplash. Remplacez-les par vos propres photos dans l'administration.
