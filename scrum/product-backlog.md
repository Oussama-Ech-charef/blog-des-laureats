# Product Backlog initial — Blog des Lauréats

**Projet :** Blog des Lauréats · Solicode Tanger  
**Product Owner :** Groupe 1  
**Statut :** Proposition initiale à examiner et valider avec le Product Owner

## 1. Objectif du backlog

Ce backlog organise les besoins du Blog des Lauréats par Epics. Il s'appuie sur la note de cadrage et la Vision Produit : permettre aux visiteurs de lire les articles et découvrir les lauréats, aux lauréats de partager leurs expériences, et aux administrateurs de gérer et modérer les publications.

Le backlog est évolutif. Le Product Owner confirme les priorités et peut modifier l'ordre selon les besoins et les retours.

## 2. Règles de rédaction et de priorisation

### Format d'une User Story

> En tant que **[profil]**, je veux **[besoin ou action]** afin de **[bénéfice]**.

### Critères INVEST

Une User Story doit être :

- **Indépendante** : aussi indépendante que possible des autres Stories.
- **Négociable** : décrit un besoin, laissant les détails de solution à discuter.
- **Utile** : apporte une valeur à un utilisateur ou au produit.
- **Estimable** : assez claire pour que l'équipe puisse estimer le travail.
- **Petite** : assez limitée pour être réalisée dans un Sprint.
- **Testable** : son résultat peut être vérifié avec des critères d'acceptation.

Les estimations ci-dessous sont initiales et relatives. Elles utilisent les Story Points de Fibonacci **1, 2, 3, 5, 8** ; elles ne représentent pas des heures.

### Priorités MoSCoW

- **Must Have** : indispensable au MVP.
- **Should Have** : important, mais reportable si nécessaire.
- **Could Have** : utile, de priorité plus faible.
- **Won't Have** : non retenu pour la version actuelle ; peut être réexaminé plus tard.

## 3. Epics

| Epic | Objectif |
|---|---|
| **E1 — Lecture & Recherche** | Lire, découvrir et retrouver les articles. |
| **E2 — Auteurs & Profils** | Gérer les profils des lauréats et consulter leur parcours. |
| **E3 — Rédaction & Modération** | Rédiger, soumettre, vérifier et suivre les articles. |
| **E4 — Administration & API** | Administrer le contenu, les accès et les échanges avec l'API. |

## 4. Backlog ordonné

Les Stories sont présentées dans l'ordre de priorité proposé. À priorité égale, l'ordre proposé aide à planifier la réalisation ; il sera confirmé avec le Product Owner.

| Ordre | ID | Epic | User Story | SP | MoSCoW |
|---:|---|---|---|---:|---|
| 1 | US-01 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux lire un article complet afin de découvrir l'expérience et les conseils qu'il présente. | 3 | Must Have |
| 2 | US-02 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux voir les derniers articles sur la page d'accueil afin de découvrir rapidement les nouvelles publications. | 3 | Must Have |
| 3 | US-03 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux filtrer les articles par catégorie afin de trouver les sujets qui m'intéressent. | 3 | Must Have |
| 4 | US-04 | E2 — Auteurs & Profils | En tant que **lauréat contributeur**, je veux me connecter et modifier mon profil afin de présenter un parcours à jour et gérer mes contributions. | 5 | Must Have |
| 5 | US-05 | E3 — Rédaction & Modération | En tant que **lauréat contributeur**, je veux rédiger et modifier un article avec des tags afin de partager et organiser mon expérience avant sa soumission. | 5 | Must Have |
| 6 | US-06 | E3 — Rédaction & Modération | En tant que **lauréat contributeur**, je veux enregistrer mon article en brouillon puis l'envoyer en attente afin de préparer sa publication et de le soumettre à vérification. | 5 | Must Have |
| 7 | US-07 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux rechercher des articles et voir les résultats sans recharger toute la page afin de trouver plus facilement un contenu pertinent. | 5 | Should Have |
| 8 | US-08 | E4 — Administration & API | En tant qu'**administrateur**, je veux modérer les articles et gérer les rôles et permissions afin de publier des contenus vérifiés et protéger les accès. | 8 | Must Have |
| 9 | US-09 | E2 — Auteurs & Profils | En tant que **visiteur**, je veux parcourir un annuaire des lauréats afin de découvrir leurs parcours et leurs profils. | 5 | Should Have |
| 10 | US-10 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux connaître le temps de lecture estimé d'un article afin de choisir un contenu adapté au temps dont je dispose. | 2 | Could Have |
| 11 | US-11 | E4 — Administration & API | En tant qu'**application cliente autorisée**, je veux consulter les articles publiés au format JSON via une API protégée par Sanctum afin d'intégrer ces contenus à un autre client approuvé. | 8 | Could Have |
| 12 | US-12 | E1 — Lecture & Recherche | En tant que **visiteur**, je veux partager un article afin de faire découvrir l'expérience d'un lauréat à d'autres personnes. | 2 | Could Have |

## 5. Règles de gestion à préciser

- Le cycle éditorial prévu est **Brouillon → En attente → Publié → Archivé**. Le Product Owner doit préciser quels rôles peuvent effectuer chaque transition et si un article peut revenir en brouillon après vérification.
- US-03 couvre le filtrage des articles par catégorie côté visiteur. La gestion des catégories par l'administrateur relève de US-08 ; elle pourra être détaillée en critères d'acceptation ou séparée en Story si le travail est trop important.
- US-07 décrit le résultat attendu sans imposer de technologie. L'équipe et le Product Owner pourront préciser le comportement d'actualisation pendant le raffinement.
- L'API JSON protégée avec Sanctum n'est pas explicitement détaillée dans la note de cadrage. US-11 reste donc une proposition secondaire à confirmer avant sa planification.
- Aucune Story n'est classée **Won't Have** pour le moment : les fonctionnalités indiquées dans le travail demandé sont incluses à différents niveaux de priorité. Une demande hors périmètre pourra recevoir cette priorité après décision du Product Owner.

## 6. Vérification INVEST et critères d'acceptation

Les Stories utilisent le format demandé, nomment un profil et un bénéfice, et sont estimées selon une échelle commune. Leur caractère petit, indépendant et testable doit être vérifié pendant le raffinement. En particulier, US-04 et US-08 peuvent nécessiter un découpage selon les règles d'accès et les écrans retenus.

Avant de planifier une Story, l'équipe et le Product Owner préciseront ses critères d'acceptation. Exemples :

- **US-01 :** l'article affiche son titre, son auteur, son contenu et sa date de publication ; un article archivé n'est pas présenté comme publié.
- **US-03 :** choisir une catégorie n'affiche que les articles associés ; un état vide est expliqué clairement.
- **US-06 :** un brouillon n'est visible que par les personnes autorisées ; l'envoi le fait passer au statut « En attente ».
- **US-08 :** seuls les rôles autorisés peuvent publier ou archiver un article et modifier les rôles des utilisateurs.

## 7. Validation avec le Product Owner

Cet ordre et ces estimations constituent une base de discussion, pas une validation déjà acquise. Le Product Owner doit confirmer les priorités Must Have, préciser les règles de modération et décider si l'API Sanctum entre dans le périmètre retenu. Les estimations seront révisées avec l'équipe après clarification des critères d'acceptation.
