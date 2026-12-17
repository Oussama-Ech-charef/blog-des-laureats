# UI Kit — Blog des Lauréats

Ce document définit les styles de la maquette de la page d’accueil. Les classes proposées utilisent Tailwind CSS et peuvent être adaptées après validation du Product Owner.

## 1. Couleurs

| Usage | Couleur | Classes Tailwind |
|---|---|---|
| Action principale, lien actif, focus | Indigo | `bg-indigo-600`, `text-indigo-600`, `ring-indigo-500` |
| Survol des actions principales | Indigo foncé | `hover:bg-indigo-700`, `hover:text-indigo-700` |
| Fond doux des actions secondaires | Indigo pâle | `bg-indigo-50`, `border-indigo-100` |
| Texte principal | Slate foncé | `text-slate-900` |
| Texte secondaire | Slate moyen | `text-slate-600`, `text-slate-500` |
| Bordures | Slate clair | `border-slate-200`, `border-slate-100` |
| Fond général | Slate très clair | `bg-slate-50` |
| Fond des panneaux et cartes | Blanc | `bg-white` |
| Conseils Carrière | Émeraude | `bg-emerald-50 text-emerald-800 border-emerald-200` |
| Tutoriels Laravel | Ambre | `bg-amber-50 text-amber-800 border-amber-200` |
| Insertion Professionnelle | Bleu | `bg-sky-50 text-sky-800 border-sky-200` |
| Architecture & Bonnes Pratiques | Violet | `bg-violet-50 text-violet-800 border-violet-200` |

Les couleurs de catégories identifient les thèmes. Le texte des badges conserve un contraste lisible sur leur fond pâle.

## 2. Typographie

La maquette utilise la police système sans empattement (`font-sans`). Les tailles restent lisibles sur téléphone comme sur ordinateur.

| Élément | Classes Tailwind |
|---|---|
| Titre principal (Hero) | `text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight leading-tight` |
| Titre de section | `text-2xl sm:text-3xl font-semibold tracking-tight` |
| Titre de carte | `text-lg font-semibold leading-snug` |
| Titre dans la modale | `text-2xl sm:text-3xl font-semibold leading-tight` |
| Texte courant | `text-sm sm:text-base leading-7` |
| Texte secondaire | `text-sm leading-6 text-slate-600` |
| Légende, date, métadonnée | `text-xs font-medium text-slate-500` |
| Petit libellé | `text-[11px] font-semibold uppercase tracking-[0.14em]` |

## 3. Mise en page et formes

- Contenu centré : `mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8`.
- Espacement vertical des sections : `py-16 sm:py-20 lg:py-24`.
- Grille d’articles : `grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3`.
- Cartes et panneaux : `rounded-2xl border border-slate-200 bg-white`.
- Ombre discrète : `shadow-sm`; au survol d’une carte, `hover:-translate-y-0.5 hover:shadow-lg transition`.
- Les filtres peuvent défiler horizontalement sur petit écran : `flex gap-2 overflow-x-auto pb-2`.

## 4. Boutons

### Bouton principal

Pour l’action mise en avant, par exemple « Explorer les articles ».

```text
inline-flex min-h-11 items-center justify-center gap-2 rounded-xl
bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm
transition hover:bg-indigo-700 focus-visible:outline-none
focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2
```

### Bouton secondaire

Pour une action utile mais moins prioritaire.

```text
inline-flex min-h-11 items-center justify-center rounded-xl border
border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700
transition hover:border-slate-300 hover:bg-slate-50 focus-visible:outline-none
focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2
```

### Bouton de filtre

État actif : `rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white`.

État inactif : `rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 hover:border-indigo-200 hover:text-indigo-700`.

## 5. Badges de catégorie

Base commune : `inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold`.

- Conseils Carrière : `bg-emerald-50 text-emerald-800 border-emerald-200`.
- Tutoriels Laravel : `bg-amber-50 text-amber-800 border-amber-200`.
- Insertion Professionnelle : `bg-sky-50 text-sky-800 border-sky-200`.
- Architecture & Bonnes Pratiques : `bg-violet-50 text-violet-800 border-violet-200`.

## 6. Champ de recherche

```text
w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4
text-sm text-slate-900 placeholder:text-slate-400 shadow-sm
focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100
```

Le champ possède un libellé accessible, même si celui-ci est visuellement masqué. Le texte indicatif ne remplace pas le libellé.

## 7. Carte d’article

- Conteneur : `group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-lg sm:p-6`.
- Ligne supérieure : badge de catégorie, puis temps de lecture ou date en `text-xs text-slate-500`.
- Titre : `mt-4 text-lg font-semibold leading-snug text-slate-900 group-hover:text-indigo-700`.
- Extrait : `mt-3 line-clamp-3 text-sm leading-6 text-slate-600`.
- Séparateur auteur : `mt-6 border-t border-dashed border-slate-200 pt-4`.
- L’action d’ouverture est un vrai bouton ou un lien avec un nom accessible.

## 8. Navigation, état vide et pied de page

- Barre de navigation : `sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur`.
- Lien actif : `text-indigo-700 font-semibold`; liens standard : `text-slate-600 hover:text-indigo-700`.
- Menu mobile : bouton avec `aria-expanded` et `aria-controls`; panneau repliable sous la barre.
- État vide : panneau centré `rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center`, avec un message et un bouton pour effacer les filtres.
- Pied de page : `bg-slate-950 text-slate-300`; titres `text-white`, liens `text-slate-400 hover:text-white`.
- Modale : fond `bg-slate-950/60`, panneau `max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl`.

## 9. Responsive et accessibilité

- Mobile d’abord : une colonne par défaut, deux à partir de `md`, trois à partir de `xl`.
- La navigation devient un menu mobile ; les champs et boutons gardent une zone d’action confortable.
- Toutes les actions sont utilisables au clavier et disposent d’un focus visible.
- La modale annonce son rôle (`role="dialog"`, `aria-modal="true"`), peut être fermée avec Échap et possède un bouton de fermeture explicite.
- Les icônes décoratives sont masquées aux lecteurs d’écran (`aria-hidden="true"`).

## 10. Données de la maquette

Les articles affichés dans `maquettes/index.html` sont des exemples fictifs destinés à montrer les composants et les interactions. Les chiffres, biographies et dates d’exemple ne décrivent pas des données réelles du Blog.
