## Algorithmique Wars
![Algorithmique Wars](img/algorithmique-wars.webp)

- [Episode 0 : les Midichloriens](episode00/README.md)
- [Episode 1 : la puissance de Skywalker](episode01/README.md)
- [Episode 2 : l'arbre des planètes](episode02/README.md)
- [Episode 3 : le réveil des Droïdes](episode03/README.md)
- [Episode 4 : L'Unicité de la Force](episode04/README.md)
- [Episode 5 : Le Recensement Galactique](episode05/README.md)
- [Episode 6 : La Séquence des Clones](episode06/README.md)
- [Episode 7 : Le Code Sith](episode07/README.md)
- [Episode 8 : La Transmission Droïde](episode08/README.md)
- [Episode 9 : Le système Holocron](episode09/README.md)
- [Episode 10 : Les Routes de l'Hyperespace](episode10/README.md)

### Langages

Chaque épisode existe en plusieurs langages, avec les mêmes tests :

| Langage    | Dossier | Lancer les tests                                                                 |
|------------|---------|----------------------------------------------------------------------------------|
| TypeScript | `ts/`   | `npm install` puis `npm test` depuis `09.algos-star-wars` (tests avec Vitest)    |
| Java       | `java/` | `mvn test` depuis `episodeXX/java` (tests avec JUnit et AssertJ)                 |
| C          | `c/`    | `cmake -B build && cmake --build build` depuis `episodeXX/c` (épisodes 0 à 7)    |
| PHP        | `php/`  | `composer install` puis `composer test` depuis `episodeXX/php` (Pest, PHP 8.3+) |
