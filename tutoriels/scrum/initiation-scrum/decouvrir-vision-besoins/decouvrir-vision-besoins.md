# Définir la vision produit et exprimer les besoins en User Stories

## 1. Les notions fondamentales

### 1.1. Vision Produit

#### Définition

La Vision Produit présente le but principal d'un projet.

Elle explique le problème, les utilisateurs et la solution.

Elle aide toute l'équipe à travailler vers le même objectif.

#### Exemple – Billetterie d'événements

Créer une plateforme web pour les organisateurs et les visiteurs.

Les organisateurs peuvent publier et gérer leurs événements.

Les visiteurs peuvent découvrir les événements et consulter leurs informations.

### 1.2. POV – Point of View

#### Définition

Le POV présente le point de vue de l'utilisateur.

Il contient trois éléments :

- **User :** Qui est l'utilisateur ?
- **Need :** Quel est son besoin ?
- **Problem :** Quel est son problème ?

Le POV aide à comprendre les besoins des utilisateurs.

#### Exemple – Billetterie d'événements

- **User :** Organisateur.
- **Need :** Publier et gérer ses événements.
- **Problem :** Il a besoin d'une plateforme simple pour présenter ses événements aux visiteurs.

**POV :**

Les organisateurs ont besoin d'une plateforme simple pour publier et gérer leurs événements, car ils veulent présenter leurs événements aux visiteurs facilement.

### 1.3. Product Goal

#### Définition

Le Product Goal est l'objectif principal du produit.

Il présente le résultat que nous voulons atteindre.

Il donne une direction au projet.

#### Exemple – Billetterie d'événements

Créer une plateforme web qui permet aux organisateurs de publier et gérer leurs événements et aux visiteurs de découvrir les événements disponibles.

### 1.4. Personas

#### Définition

Un Persona est un profil fictif.

Il représente un type d'utilisateur de l'application.

Il présente ses objectifs, ses besoins et ses motivations.

Les Personas aident à mieux comprendre les utilisateurs.

#### Exemple – Billetterie d'événements

- **Organisateur :** une personne qui veut publier et gérer ses événements.
- **Visiteur :** une personne qui veut découvrir les événements et consulter leurs informations.

### 1.5. User Stories

#### Définition

Une User Story décrit un besoin de l'utilisateur.

Elle explique ce que l'utilisateur veut faire et pourquoi.

#### Structure standard

Une User Story respecte le modèle suivant :

> En tant que [Utilisateur],  
> Je veux [Action],  
> Afin de [Objectif].

#### Exemple – Billetterie d'événements

En tant qu'organisateur,

Je veux ajouter un événement,

Afin de le présenter aux visiteurs.

### 1.6. Critères d'acceptation

#### Définition

Les critères d'acceptation sont des conditions.

Ils permettent de vérifier une fonctionnalité.

Ils doivent être clairs, précis et testables.

#### Exemple – Ajouter un événement

- Le formulaire contient un titre, une description, une date, une heure, un lieu, un prix, un nombre de places et une catégorie.
- Les champs obligatoires doivent être remplis.
- Le prix doit être positif ou égal à zéro.
- Le nombre de places doit être supérieur à zéro.
- L'événement est enregistré dans la base de données si les informations sont valides.

### 1.7. Les critères INVEST

Une bonne User Story doit respecter six critères :

| Critère | Explication |
|---|---|
| Independent | La Story est indépendante des autres Stories. |
| Negotiable | La Story peut être discutée et modifiée. |
| Valuable | La Story apporte une valeur à l'utilisateur. |
| Estimable | L'équipe peut estimer le travail. |
| Small | La Story est petite et simple. |
| Testable | La Story peut être testée. |

#### Exemple – Ajouter un événement

En tant qu'organisateur,

Je veux ajouter un événement,

Afin de le présenter aux visiteurs.

Cette User Story est claire et simple.

Elle apporte une valeur à l'organisateur.

L'équipe peut estimer le travail et tester la fonctionnalité.

### 1.8. MVP – Minimum Viable Product

#### Définition

Le MVP est la première version simple du produit.

Il contient les fonctionnalités les plus importantes.

Il permet de tester le produit avec les utilisateurs.

#### Exemple – Billetterie d'événements

**Fonctionnalités essentielles du MVP :**

- Ajouter un événement.
- Consulter ses événements.
- Modifier un événement.
- Supprimer un événement.
- Afficher les événements publiés.
- Consulter les détails d'un événement.

**Fonctionnalités futures :**

- Inscription et connexion.
- Réservation des billets.
- Paiement en ligne.
- Génération de QR Codes.
- Notifications.

---

## 2. Application pratique au Projet Technique

### 2.1. Présentation du projet

Le projet Billetterie d'événements est une plateforme web.

Elle permet aux organisateurs de publier et gérer leurs événements.

Les visiteurs peuvent découvrir les événements disponibles.

Ils peuvent consulter le titre, la description, la date, le lieu et le prix.

L'objectif est de faciliter la gestion et la découverte des événements.

### 2.2. Vision Produit

Créer une plateforme web simple qui permet aux organisateurs de publier et gérer leurs événements.

Les visiteurs peuvent découvrir les événements et consulter leurs informations.

**Valeur apportée :**

- Pour les organisateurs : publier et gérer les événements facilement.
- Pour les visiteurs : découvrir les événements rapidement.

### 2.3. Point de Vue (POV)

**Organisateur :**

L'organisateur a besoin d'une plateforme simple pour publier et gérer ses événements, car il veut présenter ses événements aux visiteurs.

**Visiteur :**

Le visiteur a besoin d'une plateforme pour découvrir les événements et leurs informations, car il veut trouver facilement des événements intéressants.

### 2.4. Product Goal

Créer une plateforme web qui aide les organisateurs à gérer leurs événements et les visiteurs à découvrir les événements disponibles.

L'objectif est de regrouper les informations dans une seule plateforme.

### 2.5. Personas cibles

Les deux Personas suivants représentent les utilisateurs de notre plateforme.

#### Persona 1 – Yassine, Organisateur

| Élément | Description |
|---|---|
| Nom | Yassine |
| Âge | 29 ans |
| Profil | Organisateur d'événements |
| Objectif | Publier et gérer ses événements. |
| Besoins | Ajouter, modifier et supprimer des événements. |
| Motivations | Présenter ses événements aux visiteurs. |
| Contraintes | Il veut une plateforme simple et rapide. |

**Scénario d'utilisation :**

Yassine organise des événements. Il utilise la plateforme pour publier les informations et gérer ses événements facilement.

#### Persona 2 – Salma, Visiteur

| Élément | Description |
|---|---|
| Nom | Salma |
| Âge | 22 ans |
| Profil | Étudiante et visiteuse |
| Objectif | Découvrir les événements disponibles. |
| Besoins | Consulter les événements et leurs détails. |
| Motivations | Trouver des événements intéressants. |
| Contraintes | Elle veut trouver les informations rapidement. |

**Scénario d'utilisation :**

Salma utilise la plateforme pour découvrir les événements. Elle consulte les dates, les lieux et les prix avant de choisir un événement.

### 2.6. User Stories et critères d'acceptation

Les User Stories présentent les besoins principaux des utilisateurs.

#### US-01 : Ajouter un événement

**User Story :**

En tant qu'organisateur,

Je veux ajouter un événement,

Afin de le présenter aux visiteurs.

**Critères d'acceptation :**

- Le formulaire contient un titre, une description, une date, une heure, un lieu, un prix, un nombre de places et une catégorie.
- Les champs obligatoires doivent être remplis.
- Le prix doit être positif ou égal à zéro.
- Le nombre de places doit être supérieur à zéro.
- L'événement est enregistré dans la base de données avec les informations de son organisateur.

#### US-02 : Consulter les détails d'un événement

**User Story :**

En tant que visiteur,

Je veux consulter les détails d'un événement,

Afin de connaître ses informations avant de participer.

**Critères d'acceptation :**

- Le visiteur peut ouvrir les détails d'un événement publié depuis la liste des événements.
- La page affiche le titre, la description, la date, l'heure, le lieu et le prix.
- Les informations correspondent à l'événement sélectionné.
- Si aucun événement n'est disponible, un message informatif apparaît.

### 2.7. Vérification des critères INVEST

Les deux User Stories respectent les critères INVEST :

- **Independent :** les deux Stories présentent deux fonctionnalités différentes et peuvent être testées séparément.
- **Negotiable :** les détails peuvent être discutés avec l'équipe.
- **Valuable :** elles apportent une valeur aux organisateurs et aux visiteurs.
- **Estimable :** l'équipe peut estimer le travail nécessaire.
- **Small :** chaque Story présente une fonctionnalité précise.
- **Testable :** les critères d'acceptation permettent de tester les fonctionnalités.

### 2.8. Définition du MVP

Le MVP de notre projet contient les fonctionnalités principales.

Il permet aux organisateurs de gérer leurs événements et aux visiteurs de les découvrir.

#### Fonctionnalités incluses dans le MVP

| Fonctionnalité | Utilisateur |
|---|---|
| Ajouter un événement | Organisateur |
| Consulter ses événements | Organisateur |
| Modifier un événement | Organisateur |
| Supprimer un événement | Organisateur |
| Afficher les événements publiés | Visiteur |
| Consulter les détails d'un événement | Visiteur |

**Remarque :**

Dans le prototype MVP, un organisateur prédéfini utilise l'espace de gestion.

L'inscription et la connexion seront ajoutées dans une version future.

#### Fonctionnalités reportées aux versions futures

| Fonctionnalité | Description |
|---|---|
| Inscription et connexion | Créer un compte et se connecter. |
| Réservation des billets | Réserver une place pour un événement. |
| Paiement en ligne | Payer les billets sur la plateforme. |
| QR Code | Générer un code pour chaque billet. |
| Notifications | Informer les utilisateurs des nouveaux événements. |

#### Conclusion sur le MVP

Le MVP se concentre sur la publication, la gestion et la consultation des événements.

Les fonctionnalités avancées seront ajoutées dans les versions futures.

---

## 3. Conclusion générale

Cette analyse permet de définir les objectifs du projet Billetterie d'événements.

Le POV présente les besoins des utilisateurs.

Le Product Goal présente le but du projet.

Les Personas représentent les utilisateurs.

Les User Stories décrivent leurs besoins.

Les critères d'acceptation permettent de tester les fonctionnalités.

Le MVP permet de commencer avec les fonctionnalités les plus importantes.