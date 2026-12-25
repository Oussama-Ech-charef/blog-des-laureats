# Diagramme de contexte — Blog des Lauréats

- **Phase :** Analyse
- **Sprint :** 1
- **Itération :** 1

Ce diagramme délimite le Blog des Lauréats comme une boîte noire et montre ses échanges avec les acteurs externes identifiés dans les personas du Sprint 0.

## Acteurs externes

Ces acteurs sont hors du système « Blog des Lauréats » :

- **Visiteur / Apprenant (Youssef)** : consulte les articles.
- **Lauréat Auteur (Sara)** : rédige et suit ses articles.
- **Modérateur / Admin (Karim)** : modère les articles et les catégories.

```mermaid
usecase-beta
Blog[Blog des Lauréats]

actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Auteur("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")

Visiteur -- Consulte les articles -- Blog
Auteur -- Rédige et suit ses articles -- Blog
Moderateur -- Modère les articles et catégories -- Blog
```
