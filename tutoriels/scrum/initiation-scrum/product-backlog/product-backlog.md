# Créer, estimer et ordonner le Product Backlog

**Projet : Billetterie d’événements**  
**Apprenant : Oussama Ech-charef**  
**Encadrant : ES-SARRAJ Fouad**  

---

## 1. Objectif de l'atelier

L'objectif de cet atelier est d'apprendre à organiser et prioriser les fonctionnalités d'un projet avec Scrum.

Nous allons utiliser :

- Le Product Backlog pour organiser les User Stories.
- Les Story Points pour estimer l'effort.
- La méthode MoSCoW pour définir les priorités.
- La Definition of Ready (DoR) pour préparer les User Stories.
- La Definition of Done (DoD) pour garantir la qualité.

L'application sera réalisée sur notre projet technique : **Billetterie d’événements**.

## 2. Le Product Backlog

### Définition

Le Product Backlog est une liste organisée de toutes les fonctionnalités et des besoins du produit.

Chaque besoin est exprimé sous forme de User Story.

Le Product Owner est responsable de la gestion et de la priorisation du Product Backlog.

### Exemple

Pour notre projet Billetterie, nous avons plusieurs besoins :

- Afficher les événements.
- Ajouter un événement.
- Gérer les catégories.
- Modifier un événement.
- Rechercher un événement.
- Réserver un billet.

## 3. Estimation avec les Story Points

### Définition

Les Story Points permettent d'estimer l'effort et la complexité d'une User Story.

L'estimation est relative. Elle ne représente pas un nombre d'heures.

### Suite de Fibonacci

Nous utilisons les valeurs suivantes :

| Story Points | Complexité |
|---|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyenne |
| 5 | Complexe |
| 8 | Très complexe |

### Exemple

- Afficher les événements : 5 SP.
- Ajouter une catégorie : 3 SP.
- Supprimer un événement : 2 SP.

Plus le nombre de Story Points est élevé, plus la Story est complexe.

L'équipe peut utiliser Planning Poker pour discuter et choisir une estimation commune.

## 4. Méthode de priorisation MoSCoW

La méthode MoSCoW permet de classer les User Stories selon leur importance.

| Priorité | Signification | Description |
|---|---|---|
| Must Have | Obligatoire | Fonctionnalité nécessaire pour le MVP. |
| Should Have | Important | Fonctionnalité importante, mais reportable. |
| Could Have | Optionnel | Fonctionnalité utile, mais non prioritaire. |
| Won't Have | Non prévu | Fonctionnalité exclue de la version actuelle. |

## 5. Product Backlog du projet Billetterie

Voici les User Stories de notre projet avec leur valeur métier, leur estimation et leur priorité.

| ID | User Story | Valeur métier | SP | Priorité |
|---|---|---|---:|---|
| US01 | En tant que visiteur, je veux afficher les événements pour découvrir les événements disponibles. | Découvrir les événements | 5 | Must |
| US02 | En tant qu'organisateur, je veux ajouter un événement pour le publier. | Publier des événements | 5 | Must |
| US03 | En tant qu'organisateur, je veux choisir une catégorie pour organiser mes événements. | Classer les événements | 2 | Must |
| US04 | En tant qu'organisateur, je veux ajouter une catégorie pour organiser les événements. | Gérer les catégories | 3 | Must |
| US05 | En tant que visiteur, je veux consulter les détails d'un événement pour connaître ses informations. | Informer les visiteurs | 3 | Should |
| US06 | En tant qu'organisateur, je veux modifier un événement pour mettre à jour ses informations. | Mettre à jour les événements | 3 | Should |
| US07 | En tant que visiteur, je veux filtrer les événements par catégorie pour trouver un événement. | Faciliter la recherche | 3 | Could |
| US08 | En tant qu'organisateur, je veux supprimer un événement pour retirer un événement non disponible. | Gérer les événements | 2 | Could |
| US09 | En tant que visiteur, je veux réserver un billet et payer en ligne pour participer à un événement. | Réaliser des réservations | 8 | Won't |

**Remarque :** Les Story Points sont des estimations initiales. L'équipe peut les ajuster après discussion.

## 6. MVP du Sprint 1

### Définition du MVP

MVP signifie Minimum Viable Product.

C'est une première version simple du produit qui contient les fonctionnalités essentielles.

### Fonctionnalités choisies

Pour notre premier Sprint, nous avons choisi les fonctionnalités Must Have :

| ID | Fonctionnalité | Story Points |
|---|---|---:|
| US01 | Afficher les événements | 5 |
| US02 | Ajouter un événement | 5 |
| US03 | Choisir une catégorie | 2 |
| US04 | Ajouter une catégorie | 3 |
| **Total** | | **15 SP** |

### Résultat attendu

À la fin du Sprint 1 :

- Le visiteur peut afficher les événements.
- L'organisateur peut ajouter un événement.
- L'organisateur peut ajouter une catégorie.
- L'organisateur peut choisir une catégorie pour un événement.

Le MVP permet de présenter les premières fonctionnalités importantes de Billetterie.

Le choix final dépend de la capacité réelle de l'équipe pendant le Sprint Planning.

## 7. Definition of Ready (DoR)

### Définition

La Definition of Ready définit les conditions qu'une User Story doit respecter avant de commencer son développement.

### Grille de validation DoR

| Critère | Condition de validation |
|---|---|
| User Story | La Story est écrite clairement. |
| Objectif | Le besoin de l'utilisateur est compris. |
| Valeur métier | La valeur pour l'utilisateur est identifiée. |
| Acceptance Criteria | Les critères d'acceptation sont écrits. |
| Estimation | La Story possède une estimation en Story Points. |
| Dépendances | Les dépendances sont identifiées. |
| Périmètre | Le travail à réaliser est clair et compréhensible. |

Une User Story est Ready lorsque tous les critères nécessaires sont validés.

## 8. Definition of Done (DoD)

### Définition

La Definition of Done définit les conditions qu'une User Story doit respecter pour être considérée comme terminée.

### Grille de validation DoD

| Critère | Condition de validation |
|---|---|
| Code | Le code est développé et organisé. |
| Fonctionnalité | La fonctionnalité fonctionne correctement. |
| Validation | Les données du formulaire sont vérifiées. |
| Database | Les opérations avec la base de données fonctionnent. |
| Tests | Les tests nécessaires sont réussis. |
| Code Review | Le code est vérifié. |
| Bugs | Les bugs bloquants sont corrigés. |
| Intégration | Le code est intégré au projet. |

Une User Story est Done lorsque tous les critères de qualité sont respectés.

## 9. Différence entre DoR et DoD

| DoR | DoD |
|---|---|
| Definition of Ready | Definition of Done |
| Avant le développement | Après le développement |
| Vérifie si la Story est prête. | Vérifie si la Story est terminée. |
| Prépare le travail. | Garantit la qualité du travail. |

## 10. Conclusion

Dans cet atelier, nous avons appris à organiser un Product Backlog et à estimer les User Stories avec les Story Points.

Nous avons utilisé la méthode MoSCoW pour définir les priorités et identifier le MVP du Sprint 1.

Enfin, nous avons défini la DoR et la DoD pour préparer le travail et garantir la qualité du produit.

Ces méthodes permettent de mieux organiser le développement de notre projet **Billetterie d’événements** avec Scrum.