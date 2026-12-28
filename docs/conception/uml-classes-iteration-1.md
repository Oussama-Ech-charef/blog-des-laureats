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

Chaque attribut décrit une donnée de l’article : `id` est son identifiant, `title` son titre, `content` son contenu, `author_name` son auteur, `reading_time` son temps de lecture et `is_published` son état de publication. Le type (`int`, `string`, `boolean`, etc.) précise la nature de la valeur stockée.
