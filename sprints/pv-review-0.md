# Procès-verbal de Sprint Review 0 : Validation du cadrage et de la maquette

## 1. Fiche d'identification

- **Sprint évalué :** Sprint 0 — Cadrage, conception et maquette d'accueil.
- **Date et modalité :** 2026-12-09 — Revue des livrables et démonstration de la maquette.
- **Participants :** Product Owner (encadrement), Scrum Master et Lead Tech Réalisation N3.
- **Objectif du Sprint :** valider le cadrage, la stack Laravel/MySQL, la page `/hello`, le backlog, l'UI Kit et la maquette d'accueil.

## 2. Démonstration de la maquette

La démonstration s'appuie sur le [prototype de la page d'accueil](../docs/conception/maquettes/index.html) et le [parcours utilisateur](../docs/conception/user-flow.md).

- **Navigation et présentation :** la proposition de valeur et les compteurs de la communauté sont visibles.
- **Filtrage par catégorie :** les catégories et l'option « Tous » filtrent les articles sans recharger la page.
- **Recherche :** les articles sont filtrés selon les mots saisis.
- **Lecture rapide :** une modale présente l'article et peut être fermée.
- **Affichage mobile (375 px) :** la grille passe à une colonne et le menu mobile peut être ouvert.

**Résultat de la démonstration :** les cinq scénarios sont validés.

**Remarque du Product Owner :** l'espace public et l'espace contributeur sont distingués. Le Sprint 1 devra ajouter une page complète de lecture d'article et traiter le cas d'une page introuvable (404).

## 3. Vérification des livrables et du socle technique

- **Cadrage et stack :** [note de cadrage](../docs/cadrage/note-cadrage.md) et [stack technique](../docs/cadrage/stack-technique.md) — acceptés.
- **Analyse et vision :** [carte d'empathie](../docs/analyse/empathie.md), [personas](../docs/analyse/personas.md) et [vision produit](../docs/produit/vision-produit.md) — acceptés.
- **Backlog :** [Product Backlog](../scrum/product-backlog.md), avec les User Stories US-01 à US-12 priorisées — accepté.
- **Conception :** [User Flow](../docs/conception/user-flow.md), [UI Kit](../docs/conception/ui-kit.md) et prototype — acceptés.
- **Application :** la route `/hello` et son test Feature sont présents dans `src/`.
- **Vérification technique effectuée le 2026-12-18 :** PHP 8.5.10, Laravel 13.48.0 et `php artisan test` — 3 tests réussis, 6 assertions.

## 4. Décision

- **Décision du Product Owner : GO.**
- Les livrables du Sprint 0 sont acceptés et l'équipe peut poursuivre avec le Sprint 1.
- Le Sprint 1 portera notamment sur la consultation détaillée d'un article, l'architecture prévue et la gestion du cas 404.
