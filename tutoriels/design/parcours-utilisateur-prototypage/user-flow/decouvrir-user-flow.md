# Comprendre le User Flow — Billetterie d'événements

**Code :** T.311.121  \
**UA :** UA.311.12  \
**Domaine :** Cadrage des besoins avec Design Thinking  \
**Projet :** Billetterie d'événements

## 1. Objectif

Ce User Flow représente le parcours d'un visiteur qui cherche un événement et veut consulter ses détails.

Il prévoit aussi le cas où la recherche ne trouve aucun événement.
    
## 2. Parcours principal

```mermaid
flowchart TD
    A[Visiteur ouvre la page d'accueil] --> B[Il saisit un événement dans la recherche]
    B --> C[Le site affiche les résultats]
    C --> D{Un événement correspond-il ?}
    D -->|Oui| E[Le visiteur choisit un événement]
    E --> F[Le site affiche les détails de l'événement]
    F --> G[Le visiteur consulte les informations de l'événement]
    D -->|Non| H[Le site affiche Aucun événement trouvé]
    H --> I[Le visiteur modifie sa recherche]
    I --> B
```

## 3. Vérification

- Le parcours commence sur la page d'accueil et se termine par la consultation des détails d'un événement ou l'affichage d'un état vide.
- Le losange représente le choix selon la présence de résultats.
- Les flèches `Oui` et `Non` montrent les deux chemins possibles.
- Le diagramme utilise la syntaxe Mermaid `flowchart TD`.
