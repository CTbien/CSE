# 🏆 CSE - ClubSport

[![Symfony Version](https://img.shields.io/badge/Symfony-7.4-black.svg?style=flat-flat&logo=symfony)](https://symfony.com/)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.2-blue.svg?style=flat-flat&logo=php)](https://www.php.net/)
[![EasyAdmin Version](https://img.shields.io/badge/EasyAdmin-5.0-purple.svg?style=flat-flat)](https://github.com/EasyCorp/EasyAdminBundle)
[![License](https://img.shields.io/badge/License-Proprietary-red.svg?style=flat-flat)](#)

**ClubSport (CSE)** est une application web moderne et robuste conçue pour simplifier la gestion opérationnelle et le suivi sportif au sein d'un club ou d'un Comité Social et Économique (CSE). Elle permet d'unifier l'administration globale, le recrutement des membres, la planification d'entraînements et le suivi personnalisé des objectifs physiques des athlètes.

---

## 🚀 Fonctionnalités Principales

### 🛡️ 1. Gestion Multi-Rôles et Droits d'Accès
L'application propose une structure hiérarchique stricte et dynamique basée sur les grades des membres :
*   **Administrateur (Membres du bureau/président)** : Gestion globale de la structure, création des clubs et supervision complète via un back-office premium.
*   **Animateur / Entraîneur (Staff technique)** : Planification des événements sportifs, assignation des objectifs physiques et suivi de l'évolution des athlètes.
*   **Sportif / Adhérent (Membres actifs)** : Consultation du planning de son club, déclaration de présence/absence motivée et suivi de ses objectifs d'entraînement.

### 🤝 2. Recrutement Contextuel & Intégration
*   **Processus d'invitation fluide** : Les présidents de clubs peuvent recruter directement des adhérents libres (sans club associé).
*   **Sous-grades personnalisés** : Attribution d'un niveau ou sous-grade (ex : couleur de ceinture, catégorie d'âge) propre à la discipline et au club concerné.

### 📅 3. Événements et Suivi de Présence Intelligent
*   **Invitations automatiques** : La création d'un événement (entraînement, match, rassemblement) génère instantanément des feuilles de présence `En attente` pour l'ensemble des membres du club.
*   **Justification des absences** : Les sportifs peuvent renseigner d'un clic leur présence ou motiver leur absence (blessure, contrainte personnelle), offrant un suivi en temps réel aux entraîneurs.

### 🎯 4. Objectifs de Performance Athlétique
*   **Suivi personnalisé** : Les entraîneurs fixent des objectifs clairs et mesurables (ex : *"Améliorer l'endurance cardiovasculaire"* ou *"Maîtriser l'enchaînement technique A"*).
*   **Statuts dynamiques** : L'athlète ou le coach peuvent faire évoluer l'état de l'objectif (`En cours`, `Atteint`, `Non atteint`).

---

## 🛠️ Technologies Utilisées

*   **Framework Principal** : [Symfony 7.4.*](https://symfony.com/) (Architecture MVC, Injection de dépendances et Sécurité de pointe)
*   **Moteur de Templates** : Twig (pour des vues riches, dynamiques et sécurisées contre les failles XSS)
*   **Back-Office** : EasyAdmin 5.0 (panneau d'administration épuré et ultra-rapide)
*   **Base de Données & ORM** : MySQL (ou PostgreSQL) avec **Doctrine ORM v3.6** & **Doctrine Migrations**
*   **Styling** : Vanilla CSS 3 premium avec variables modernes, transitions fluides et responsive design complet
*   **Outils de développement** : MakerBundle pour la génération de code, Symfony Console

---

## ⚙️ Installation et Lancement

Suivez ces instructions pour déployer le projet localement dans votre environnement de développement :

### Prérequis
*   **PHP** >= 8.2 (avec extensions `ctype` et `iconv` activées)
*   **Composer**
*   Un serveur de base de données (**MySQL** / MariaDB via XAMPP ou Docker)

### 1. Cloner le dépôt et installer les dépendances
```bash
# Installer les dépendances PHP requises
composer install
```

### 2. Configuration des variables d'environnement
Créez ou modifiez le fichier `.env.local` à la racine pour renseigner vos identifiants de base de données :
```env
DATABASE_URL="mysql://root:password@127.0.0.1:3306/club?serverVersion=8.0.32&charset=utf8mb4"
```

### 3. Initialiser la base de données et les schémas
```bash
# Créer la base de données
php bin/console doctrine:database:create

# Appliquer les migrations de structure
php bin/console doctrine:migrations:migrate --no-interaction
```

### 4. Alimenter la base de données (Seeders & Démo)
Insérez les grades par défaut indispensables au bon fonctionnement de la sécurité et créez votre premier compte administrateur :
```bash
# 1. Insérer les grades de base (Administration, Entraîneur, Adhérent)
php bin/console app:seed-grades

# 2. Créer le compte administrateur système principal
php bin/console app:create-admin
```

### 5. Lancer le serveur local
```bash
# Démarrer le serveur interne de développement Symfony
symfony server:start
# OU via PHP standard :
php -S 127.0.0.1:8000 -t public/
```
Rendez-vous sur [http://localhost:8000](http://localhost:8000) 🚀

---

## 💡 Ce que j'ai appris (Défis Techniques Résolus)

Dans le cadre du développement autonome de cette application, j'ai surmonté plusieurs challenges d'architecture qui témoignent de ma maîtrise de Symfony :

### 🧠 Challenge 1 : Sécurisation et Optimisation de la Session Utilisateur (`__serialize`)
**Contexte** : Lors de la sérialisation de l'entité `User` dans la session par Symfony Security, stocker le hash brut du mot de passe présente un risque de sécurité inutile, tandis que l'ignorer empêche la détection des changements de mot de passe par le système de sécurité.
**Résolution** : En exploitant les capacités avancées introduites dans les versions récentes de Symfony (7.3/7.4), j'ai implémenté une méthode `__serialize()` sur mesure. Celle-ci génère une signature non inversible `crc32c` du hash du mot de passe uniquement pour la session. Cela garantit une imperméabilité totale de la session tout en préservant le mécanisme natif de détection de modification des identifiants :
```php
public function __serialize(): array
{
    $data = (array) $this;
    // Signature non inversible pour sécuriser les données stockées en session
    $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);
    
    return $data;
}
```

### 🎯 Challenge 2 : Isolation contextuelle de formulaires (`RecruitMemberType`)
**Contexte** : Lors du recrutement d'un adhérent par le Président d'un club, le formulaire proposait tous les sous-grades de la base de données globale. Cela présentait une faille fonctionnelle majeure (un président pouvait affecter un grade d'un club concurrent).
**Résolution** : J'ai personnalisé le formulaire en injectant l'entité `Club` du recruteur via les `OptionsResolver` et en filtrant dynamiquement les entités `SubGrade` à l'aide d'un `query_builder` personnalisé au sein du composant `EntityType` :
```php
$builder->add('subGrade', EntityType::class, [
    'class' => SubGrade::class,
    'choice_label' => 'name',
    'required' => false,
    'query_builder' => function (EntityRepository $er) use ($options) {
        return $er->createQueryBuilder('s')
            ->where('s.club = :club')
            ->setParameter('club', $options['club']);
    },
]);
```

### ⚡ Challenge 3 : Automatisation de la gestion des présences lors de la création d'événements
**Contexte** : Inviter manuellement ou asynchronement chaque athlète à un entraînement ou un match créé par un coach est fastidieux et source d'erreurs d'affichage.
**Résolution** : J'ai mis en place une logique métier transactionnelle dans `EventController::create` : dès la validation du formulaire d'événement, la liste des membres associés au club est parcourue pour instancier et persister en cascade une entité `Attendance` en état `En attente`. Cette approche garantit la cohérence immédiate des données et supprime tout besoin d'appels ou de calculs superflus côté front-end lors de l'affichage du calendrier.
