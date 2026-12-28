# Diagramme de classes — Sprint 1 (Itération 1)

- **Phase :** Conception
- **Périmètre :** Données métier du Blog pour le Sprint 1.
- **Itération du diagramme :** Itération 1.

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```
