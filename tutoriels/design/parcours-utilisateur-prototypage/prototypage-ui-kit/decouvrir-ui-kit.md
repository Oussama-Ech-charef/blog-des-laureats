# Découvrir l’UI Kit — Billetterie d’événements

**Code :** T.311.122  
**UA :** UA.311.12  
**Domaine :** Cadrage des besoins avec Design Thinking  
**Projet :** Billetterie d’événements

## 1. Objectif

Définir les couleurs, les textes et les composants de base pour garder une interface cohérente et responsive.

## 2. Couleurs et typographie

| Usage | Classes Tailwind CSS |
|---|---|
| Couleur principale | `bg-indigo-600`, `text-indigo-600` |
| Survol | `hover:bg-indigo-700` |
| Fond de page | `bg-slate-50` |
| Fond des cartes | `bg-white` |
| Texte principal | `text-slate-900` |
| Texte secondaire | `text-slate-600` |
| Titre de page | `text-3xl font-bold` |
| Titre de carte | `text-xl font-semibold` |
| Texte normal | `text-base` |
| Petit texte | `text-sm` |
| Bordures et ombres | `rounded-sm shadow-sm` |

## 3. Composants principaux

### Header — barre de navigation
- **Rôle :** afficher le logo et les liens de navigation.
- **Classes :** `bg-white shadow-sm mx-auto max-w-7xl px-4`.
- **Mobile :** logo et menu déroulant.
- **Desktop :** logo et navigation horizontale.

### Hero — zone d’accueil
- **Rôle :** présenter la billetterie et permettre la recherche d'événements.
- **Classes :** `bg-indigo-600 text-white px-4 py-12 text-center`.
- **Mobile :** titre `text-3xl` et recherche verticale.
- **Desktop :** titre `text-4xl` et contenu centré dans `max-w-3xl`.

### Carte d’événement
- **Rôle :** afficher le titre, la date, le lieu et le prix.
- **Classes :** `bg-white rounded-lg shadow-sm overflow-hidden p-4`.
- **Mobile :** une colonne avec un bouton facile à toucher.
- **Desktop :** grille `grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3`.

### Footer — pied de page
- **Rôle :** afficher les liens utiles et les informations de contact.
- **Classes :** `bg-slate-900 text-white px-4 py-8`.
- **Mobile :** informations verticales.
- **Desktop :** informations réparties en plusieurs colonnes.

### Utilisation de Preline UI

Preline UI propose des composants prêts à l'emploi basés sur Tailwind CSS, comme Navbar et les menus. Ils peuvent être personnalisés selon notre UI Kit.

## 4. Vérification

- Les couleurs et les tailles de texte sont définies avec Tailwind CSS.
- Les 4 composants sont décrits pour mobile et desktop.
- Le design respecte le parcours utilisateur défini dans le User Flow.