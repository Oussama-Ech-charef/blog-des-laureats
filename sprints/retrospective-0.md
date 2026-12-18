# Rétrospective de Sprint 0 : Cadrage, conception et maquette

## 1. Fiche d'identification

- **Sprint évalué :** Sprint 0 — Cadrage, conception et maquette d'accueil.
- **Date :** 2026-12-09.
- **Participants :** Scrum Master, Lead Tech et équipe de développement.
- **Cadre :** échange constructif pour améliorer la façon de travailler au Sprint 1.

## 2. Bilan du Sprint

### Ce qui a bien fonctionné

- La maquette HTML/Tailwind a permis de présenter le parcours avant le développement des fonctionnalités.
- Les documents de cadrage, d'analyse, de conception et le backlog donnent une base commune à l'équipe.
- La route `/hello` et les tests automatisés ont permis de vérifier le socle Laravel.

### Ce qui a posé difficulté

- Certains documents demandaient un alignement de périmètre et de chemins relatifs.
- La compacité et la cohérence des documents nécessitent une vérification régulière.

### Ce que nous avons appris

- Vérifier les liens et les chemins dès la rédaction évite les corrections tardives.
- Tester chaque fonctionnalité avant la revue facilite sa démonstration et sa validation.
- Les critères d'acceptation doivent inclure les cas normaux et les erreurs, notamment la page 404.

## 3. Actions d'amélioration pour le Sprint 1

- **Action 1 — Vérifier les documents avant la revue.**  
  **Responsable :** Lead Tech.  
  **Mesure :** aucun lien cassé et aucun document Markdown de plus de 150 lignes à la Sprint Review 1.

- **Action 2 — Tester chaque User Story.**  
  **Responsable :** équipe de développement.  
  **Mesure :** les tests PHPUnit couvrent les cas nominaux et les erreurs prévues, dont la réponse 404 pour la lecture d'un article.

- **Action 3 — Vérifier l'incrément avant sa présentation.**  
  **Responsable :** équipe de développement.  
  **Mesure :** exécuter `php artisan test` et `npm run build` avant la Sprint Review 1 et conserver les résultats avec les livrables du sprint.

## 4. Règles d'équipe retenues

- Présenter les livrables terminés et noter les retours du Product Owner à chaque Sprint Review.
- Lancer les tests PHPUnit et la compilation Vite avant de déclarer une User Story terminée.
- Transformer chaque difficulté relevée en action concrète, avec un responsable et un critère de vérification.
