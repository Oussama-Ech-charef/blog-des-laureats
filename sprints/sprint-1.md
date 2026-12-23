# Sprint 1 — Création de la page d'accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 1
- **Titre :** Création de la page d'accueil sous Laravel
- **Niveau d'encadrement :** Découvrir (Imiter)
- **Durée prévue :** 10 jours ouvrés
- **Date de début :**
- **Date de fin :**

## 2. Objectif du Sprint

Permettre aux lecteurs de voir les articles publiés sur la page d'accueil et de lire un article complet.

### User Story sélectionnée

**US-01 — Lire un article (Epic 1, 2 points)**

> En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

### Critères d'acceptation

- La page d'accueil affiche les articles publiés.
- Le lecteur peut parcourir les articles avec la pagination.
- Le lecteur peut ouvrir un article complet.
- La page affiche le titre, l'auteur, la date et le contenu.
- Un article en brouillon ou introuvable affiche une page 404.

## 3. Travail à réaliser

Chaque tâche est liée à US-01.

Chaque Issue a un message de commit. Le message contient `Closes #X` pour fermer l'Issue après le Push du commit.

### Issue #7 — [US-01] Planifier le Sprint 1 et publier les Issues

**Travail à faire :**
- Découper US-01 en petites tâches.
- Préparer le fichier `sprints/sprint-1.md`.
- Créer les 8 Issues du Sprint.

**Résultat attendu :**
Le fichier Sprint 1 et les 8 Issues sont prêts.

**Commit :**
`docs(scrum): prepare sprint 1 and issues (Closes #7)`

### Issue #8 — [US-01] Architecture MVC et ADR-01

**Travail à faire :**
- Comprendre le rôle du Model, View et Controller.
- Comprendre le rôle du Service.
- Expliquer le choix de MVC + Service dans ADR-01.

**Résultat attendu :**
`docs/architecture/adr-01-consultation-article.md`

**Commit :**
`docs(architecture): document MVC and Service with ADR-01 (Closes #8)`

### Issue #9 — [US-01] Créer les diagrammes UML

**Travail à faire :**
- Créer le diagramme de contexte.
- Créer les diagrammes de cas d'utilisation.
- Créer le diagramme de classes Article.

**Résultat attendu :**
- `docs/analyse/uml-contexte-iteration-1.md`
- `docs/analyse/uml-cas-visiteur-iteration-1.md`
- `docs/analyse/uml-cas-sprint-1-iteration-1.md`
- `docs/conception/uml-classes-iteration-1.md`

**Commit :**
`docs(uml): add context, use case and class diagrams (Closes #9)`

### Issue #10 — [US-01] Créer la base de données MySQL

**Travail à faire :**
- Créer la migration `articles`.
- Créer le Model `Article`.
- Créer `ArticleFactory`.
- Créer `ArticleSeeder`.
- Vérifier la connexion MySQL.

**Résultat attendu :**
La table articles et ses données de test sont prêtes.

**Commit :**
`feat(db): add Article migration, model, factory and seeder (Closes #10)`

### Issue #11 — [US-01] Créer ArticleService

**Travail à faire :**
- Créer `ArticleService`.
- Afficher la liste des articles.
- Rechercher un article publié.

**Résultat attendu :**
`ArticleService` permet de récupérer les articles publiés.

**Commit :**
`feat(service): add ArticleService (Closes #11)`

### Issue #12 — [US-01] Créer les Controllers, Routes et vues Blade

**Travail à faire :**
- Créer `HomeController`.
- Créer `ArticleController`.
- Créer les Routes.
- Créer les vues Blade.
- Ajouter la page 404.
- Ajouter la pagination.
- Ajouter `favicon.svg`.

**Résultat attendu :**
- `home.blade.php`
- `articles/show.blade.php`
- `errors/404.blade.php`

**Commit :**
`feat(web): add controllers, routes and Blade views (Closes #12)`

### Issue #13 — [US-01] Écrire les tests PHPUnit

**Travail à faire :**
- Configurer `RefreshDatabase`.
- Créer `ArticleServiceTest`.
- Créer `ArticleConsultationTest`.
- Tester un article publié.
- Tester les erreurs 404.

**Résultat attendu :**
Les tests PHPUnit passent.

**Commit :**
`test(phpunit): test article consultation (Closes #13)`

### Issue #14 — [US-01] Vérifier la DoD et clôturer le Sprint 1

**Travail à faire :**
- Vérifier la DoD.
- Préparer la Sprint Review.
- Faire le test utilisateur.
- Préparer le Sprint 2.
- Écrire la Rétrospective.

**Résultat attendu :**
- `docs/qualite/rapport-dod-sprint-1.md`
- `sprints/pv-review-1.md`
- `docs/design-thinking/test-utilisateur-sprint-1.md`
- `scrum/backlog-refinement-s2.md`
- `sprints/retrospective-1.md`

**Commit :**
`docs(sprint): complete Sprint 1 review and retrospective (Closes #14)`

## 4. Productions attendues

### Documentation

- Le fichier `sprints/sprint-1.md`.
- Les 8 Issues GitHub.
- Les diagrammes UML.
- Le fichier ADR-01.
- Le rapport DoD.
- Le compte-rendu Review.
- Le test utilisateur.
- Le Refinement du Sprint 2.
- La Rétrospective.

### Application

- La table `articles`.
- Le Model `Article`.
- `ArticleFactory` et `ArticleSeeder`.
- `ArticleService`.
- `HomeController` et `ArticleController`.
- Les Routes et les vues Blade.
- Les tests PHPUnit.

## 5. Definition of Done (DoD)

Le Sprint est terminé lorsque :

- [ ] Les 8 Issues sont créées et liées à US-01.
- [ ] Les diagrammes UML sont créés.
- [ ] Le fichier ADR-01 est prêt.
- [ ] La migration et le Model Article sont prêts.
- [ ] La Factory et le Seeder sont prêts.
- [ ] `ArticleService` fonctionne.
- [ ] La page d'accueil affiche les articles publiés.
- [ ] La pagination fonctionne.
- [ ] La page affiche un article complet.
- [ ] Un article en brouillon ou introuvable affiche une page 404.
- [ ] Les tests PHPUnit passent.
- [ ] La Sprint Review est préparée.
- [ ] La Rétrospective est écrite.
- [ ] Les Issues sont fermées par les commits correspondants.

## 6. Vérification du travail

À la fin du Sprint, vérifier que :

- La page d'accueil affiche les articles publiés.
- La pagination fonctionne.
- Un lecteur peut ouvrir un article.
- Le titre, l'auteur, la date et le contenu sont affichés.
- Un article en brouillon ou introuvable affiche une page 404.
- Les tests PHPUnit passent.

## 7. Bilan du Sprint

- **Travail réalisé :**
- **Travail restant :**
- **Difficultés rencontrées :**