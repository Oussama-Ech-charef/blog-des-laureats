# Fiche technique : Planifier, découper et piloter un Sprint de développement

## 1. Informations générales

- **Mission :** M5 – Collaborer au sein d'une équipe technique agile
- **Compétence :** C.351 – Piloter un projet avec Scrum
- **Atelier :** Sprint Planning & Execution
- **Projet technique :** Billetterie d'événements
- **Durée du Sprint :** 1 semaine
- **Apprenant :** Oussama Ech-charef
- **Encadrant :** ES-SARRAJ Fouad

---

## 2. Objectif de l'atelier

L'objectif de cet atelier est de préparer et piloter un Sprint de développement avec la méthode Scrum.

Il consiste à :

- Définir un Sprint Goal.
- Sélectionner les User Stories prioritaires.
- Découper les User Stories en micro-tâches techniques.
- Estimer le temps nécessaire pour chaque tâche.
- Organiser le travail avec un tableau Kanban.
- Suivre l'avancement avec le Daily Scrum.

## 3. Sprint Goal

Le Sprint Goal définit l'objectif principal à atteindre pendant le Sprint.

**Sprint Goal :**

Permettre à l'organisateur d'ajouter des événements et aux visiteurs de consulter les événements publiés et leurs détails.

**Valeur apportée :**

L'organisateur peut gérer ses événements et les visiteurs peuvent découvrir les événements disponibles.

## 4. Sprint Backlog

Le Sprint Backlog contient les User Stories sélectionnées pour ce Sprint.

| ID | User Story | Priorité |
|---|---|---|
| US-01 | En tant qu'organisateur, je veux ajouter un événement. | Must |
| US-02 | En tant que visiteur, je veux consulter les événements publiés. | Must |
| US-03 | En tant que visiteur, je veux consulter les détails d'un événement. | Must |

## 5. Découpage en micro-tâches techniques

Chaque User Story est divisée en petites tâches techniques estimées entre 1 et 3 heures.

### US-01 : Ajouter un événement

| Micro-tâches techniques | Estimation |
|---|---:|
| Créer le formulaire HTML d'ajout. | 2h |
| Ajouter la validation des données en PHP. | 2h |
| Enregistrer l'événement dans MySQL. | 2h |
| Tester l'ajout d'un événement. | 1h |
| **Total** | **7h** |

### US-02 : Consulter les événements publiés

| Micro-tâches techniques | Estimation |
|---|---:|
| Récupérer les événements depuis MySQL. | 2h |
| Filtrer les événements publiés. | 1h |
| Afficher les événements en HTML/CSS. | 2h |
| Tester l'affichage des événements. | 1h |
| **Total** | **6h** |

### US-03 : Consulter les détails d'un événement

| Micro-tâches techniques | Estimation |
|---|---:|
| Créer la page details.php. | 2h |
| Récupérer un événement par son ID. | 2h |
| Afficher les informations de l'événement. | 1h |
| Tester la page des détails. | 1h |
| **Total** | **6h** |

### Récapitulatif des estimations

| User Story | Estimation |
|---|---:|
| US-01 | 7h |
| US-02 | 6h |
| US-03 | 6h |
| **Total général** | **19h** |

La charge totale estimée est de 19 heures de travail pour ce Sprint.

## 6. Organisation du tableau Kanban

Le tableau Kanban permet de visualiser l'avancement des tâches pendant le Sprint.

Il contient trois colonnes principales :

| Colonne | Description |
|---|---|
| To Do | Tâches à réaliser. |
| In Progress | Tâches en cours de réalisation. |
| Done | Tâches terminées et vérifiées. |

### Exemple de tableau Kanban

| To Do | In Progress | Done |
|---|---|---|
| Créer le formulaire HTML. | Validation PHP. | Connexion MySQL. |
| Créer la page details.php. | Affichage des événements. | Création de la base de données. |

### Limitation WIP

WIP signifie *Work In Progress*.

C'est la limite du nombre de tâches en cours de réalisation.

**Règle appliquée :**

La limite WIP est fixée à 2 tâches maximum dans la colonne In Progress.

Cela permet de réduire le travail simultané et de terminer les tâches avant d'en commencer de nouvelles.

## 7. Organisation du Daily Scrum

Le Daily Scrum est une réunion quotidienne de 15 minutes.

Son objectif est de suivre l'avancement du Sprint et d'identifier les obstacles.

Chaque développeur répond à trois questions :

1. **Qu'ai-je fait hier ?** Présenter le travail réalisé.
2. **Que vais-je faire aujourd'hui ?** Présenter le travail prévu.
3. **Quels sont les obstacles ?** Identifier les problèmes qui bloquent le travail.

### Simulation d'un Daily Scrum

**Situation :**

Pendant le développement de US-01, un problème de connexion à MySQL empêche l'enregistrement des événements.

**Réponses du développeur :**

- Hier : J'ai créé le formulaire HTML d'ajout.
- Aujourd'hui : Je vais terminer l'enregistrement des événements.
- Blocage : La connexion à MySQL ne fonctionne pas.

**Solution proposée :**

1. Vérifier les informations de connexion dans `database.php`.
2. Corriger les paramètres de connexion.
3. Tester la connexion à MySQL.
4. Vérifier l'enregistrement avec une requête INSERT.

**Résultat :**

Le problème est résolu et le développement peut continuer.

## 8. Definition of Done (DoD)

Une User Story est considérée comme terminée lorsque :

- Le développement est réalisé.
- Les données sont correctement enregistrées ou affichées.
- Les fonctionnalités sont testées.
- Aucune erreur importante ne bloque l'utilisation.
- Les critères d'acceptation sont respectés.

## 9. Résultat attendu du Sprint

À la fin du Sprint, l'application Billetterie d'événements doit permettre :

- À l'organisateur d'ajouter un événement.
- Aux visiteurs de consulter les événements publiés.
- Aux visiteurs de consulter les détails d'un événement.

## 10. Conclusion

La planification et le pilotage du Sprint permettent d'organiser le travail de manière claire et progressive.

Le Sprint Goal donne une direction, le Sprint Backlog organise les tâches, le Kanban visualise l'avancement et le Daily Scrum permet d'identifier rapidement les obstacles.