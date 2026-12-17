# Découvrir l’UI Kit — Billetterie d’événements

**Code :** T.311.122  
**UA :** UA.311.12  
**Domaine :** Cadrage des besoins avec Design Thinking  
**Projet :** Billetterie d’événements

## 1. Objectif

Le UI Kit permet de garder le même design dans toutes les pages.

Il définit les couleurs, les textes et les composants du site.

Le design doit fonctionner sur mobile et ordinateur.

## 2. Couleurs et typographie

| Usage | Classes Tailwind CSS |
|---|---|
| Couleur principale | `bg-indigo-600`, `text-indigo-600` |
| Survol | `hover:bg-indigo-700` |
| Fond de page | `bg-slate-50` |
| Fond des cartes | `bg-white` |
| Texte principal | `text-slate-900` |
| Texte secondaire | `text-slate-600` |
| Grand titre | `text-3xl font-bold` |
| Titre de carte | `text-xl font-semibold` |
| Texte normal | `text-base` |
| Petit texte | `text-sm` |
| Coins arrondis | `rounded-lg` |
| Ombre légère | `shadow-sm` |

## 3. Les 4 composants principaux

### A. Header — Barre de navigation

- **Rôle :** afficher le logo et les liens du site.
- **Classes :** `bg-white shadow-sm flex items-center justify-between mx-auto max-w-7xl px-4`.
- **Mobile :** afficher le logo et un bouton menu.
- **Desktop :** afficher le logo et les liens horizontaux.

### B. Hero Section — Zone d’accueil

- **Rôle :** présenter le site et rechercher des événements.
- **Classes :** `bg-indigo-600 text-white px-4 py-12 text-center`.
- **Mobile :** afficher un titre `text-3xl` et une recherche verticale.
- **Desktop :** afficher un titre `md:text-4xl` et une recherche horizontale.

### C. Card — Carte d’événement

- **Rôle :** afficher le titre, la date, le lieu et le prix d'un événement.
- **Classes :** `bg-white rounded-lg shadow-sm overflow-hidden p-4`.
- **Mobile :** afficher une carte par ligne avec un bouton facile à utiliser.
- **Desktop :** afficher plusieurs cartes avec une grille :
  `grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3`.

### D. Footer — Pied de page

- **Rôle :** afficher les liens utiles et les informations de contact.
- **Classes :** `bg-slate-900 text-white px-4 py-8`.
- **Mobile :** afficher les informations en une colonne.
- **Desktop :** afficher les informations en trois colonnes :
  `grid grid-cols-1 gap-6 md:grid-cols-3`.

## 4. Utilisation de Preline UI

Preline UI propose des composants prêts à utiliser avec Tailwind CSS.

Exemples :
- Navbar : barre de navigation.
- Dropdown : menu déroulant.
- Card : carte d'information.

Nous pouvons modifier ces composants selon le design de notre projet.

## 5. Vérification

- Les couleurs et les textes sont définis avec Tailwind CSS.
- Les 4 composants sont expliqués.
- Le design fonctionne sur mobile et ordinateur.
- Le design respecte le User Flow du projet.
- Le fichier est enregistré sur la branche `sprint0`.