---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode N3 - Projet : Billetterie d'événements"
footer: "Encadrant : ES-SARRAJ Fouad | Solicode Tanger"
---

<style>
@import url('./style.css');
</style>

<!-- _class: cover -->

<div class="logos">
  <img src="./images/ofppt.jpg" alt="OFPPT" class="logo">
  <img src="./images/solicode.png" alt="Solicode" class="logo">
</div>

# Product Backlog

## Estimation et priorisation

**Story Points · MoSCoW · DoR · DoD**

Projet : Billetterie d'événements

Apprenant : Oussama Ech-charef

Encadrant : ES-SARRAJ Fouad

---

## Plan de présentation
1. Introduction et objectif de l'atelier
2. Le Product Backlog
3. Estimation avec les Story Points
4. Priorisation avec la méthode MoSCoW
5. Application au projet Billetterie
6. Définition du MVP – Sprint 1
7. Definition of Ready (DoR)
8. Definition of Done (DoD)
9. Conclusion

---

## 1. Pourquoi un Product Backlog ?

Le Product Backlog organise les besoins du projet.

Il contient les **User Stories**.

Exemple :
- Afficher les événements.
- Ajouter un événement.
- Gérer les catégories.

**Responsable : Product Owner**

---

## 2. User Story : exprimer un besoin

Une User Story décrit un besoin du point de vue de l'utilisateur.

### Format

En tant que **[utilisateur]**,

Je veux **[action]**,

Afin de **[bénéfice]**.

### Exemple

En tant que visiteur,

Je veux afficher les événements,

Afin de découvrir les événements disponibles.

---

## 3. Estimation : Story Points

Les Story Points évaluent l'effort et la complexité d'une Story.

### Suite de Fibonacci

| Points | Complexité |
|:---:|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyenne |
| 5 | Complexe |
| 8 | Très complexe |

**Attention :** Story Points ≠ Heures.

---

## 4. Priorisation : MoSCoW

MoSCoW classe les fonctionnalités par importance.

| Priorité | Signification |
|---|---|
| Must | Indispensable |
| Should | Important |
| Could | Optionnel |
| Won't | Reporté |

**Objectif : choisir les fonctionnalités du MVP.**

---

## 5. Exemple : Backlog Billetterie

| User Story | Valeur métier | SP | Priorité |
|---|---|:---:|---|
| Afficher les événements | Découverte | 3 | Must |
| Ajouter un événement | Publication | 5 | Must |
| Ajouter une catégorie | Organisation | 3 | Must |
| Classer un événement | Classement | 2 | Must |
| Voir les détails | Information | 3 | Should |
| Filtrer par catégorie | Recherche | 3 | Could |
| Paiement en ligne | Réservation | 8 | Won't |

*Estimations proposées pour l'exemple.*

---

## 6. MVP : Sprint 1

**MVP = Minimum Viable Product**

La première version contient les fonctionnalités essentielles.

### Notre choix

- Afficher les événements.
- Ajouter un événement.
- Ajouter une catégorie.
- Associer un événement à une catégorie.

**Total estimé : 13 Story Points**

---

## 7. Definition of Ready (DoR)

La DoR définit les conditions avant le développement.

### Une Story doit être :

- Claire et compréhensible.
- Utile pour l'utilisateur.
- Accompagnée de critères d'acceptation.
- Estimée en Story Points.
- Sans dépendances inconnues.

**DoR = Prête à commencer.**

---

## 8. Definition of Done (DoD)

La DoD définit les conditions pour terminer une Story.

### Une Story doit être :

- Développée.
- Testée.
- Fonctionnelle.
- Vérifiée par Code Review.
- Intégrée au projet.
- Sans bug bloquant.

**DoD = Terminée avec qualité.**

---

## 9. Conclusion

### À retenir

| Notion | Rôle |
|---|---|
| Product Backlog | Organiser les besoins |
| Story Points | Estimer l'effort |
| MoSCoW | Définir les priorités |
| MVP | Construire l'essentiel |
| DoR | Préparer le travail |
| DoD | Garantir la qualité |

**Bien organiser pour mieux développer !**