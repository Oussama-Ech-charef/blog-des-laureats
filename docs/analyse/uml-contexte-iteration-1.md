# Diagramme de contexte — Blog des Lauréats

- **Phase :** Analyse
- **Sprint :** 1
- **Itération :** 1

Ce diagramme délimite le Blog des Lauréats comme une boîte noire et montre ses échanges avec les acteurs externes identifiés dans les personas du Sprint 0.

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
