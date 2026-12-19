### Episode 11 : Le Recensement des Vengeurs

Plusieurs feuilles de mission ont été compilées. Le Q.G. veut savoir combien de fois chaque héros a été appelé.

Même idiome que l'épisode précédent, mais avec **deux tableaux de sortie en parallèle** : un pour les noms distincts, un pour leurs compteurs (`out_names[i]` va avec `out_counts[i]`).

Ta mission : remplir `out_names` avec les noms distincts (dans l'ordre d'apparition) et `out_counts` avec le nombre d'apparitions de chacun, puis retourner le nombre de noms distincts.

## Pièges
- Liste vide
- Un seul nom, plusieurs fois

```c
int census(const char **names, int count, const char **out_names, int *out_counts);
```

### Compiler et exécuter

```bash
cd episode11/c
cmake -B build
cmake --build build
./build/bin/avengersCensus
./build/bin/avengersCensus_tests
```

Ou avec `make` :

```bash
cd episode11/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

En Java, plutôt que deux tableaux parallèles, on **regroupe** le nom et son compteur dans un même objet : le `record HeroCount(String name, int count)` fourni. La méthode retourne une liste de `HeroCount`.

Un `record` ne se modifie pas : pour incrémenter un compteur, on remplace l'élément de la liste (`counts.set(i, new HeroCount(name, count + 1))`).

Interdit : `Map`. Bonus : refais l'exercice avec une `LinkedHashMap` et compare les deux versions.

```java
public static List<HeroCount> census(String[] names)
```

#### Compiler et exécuter

```bash
cd episode11/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

En PHP, plutôt que deux tableaux parallèles, on **regroupe** le nom et son compteur dans un même objet : la classe `HeroCount` fournie (`$heroCount->name`, `$heroCount->count`). La méthode retourne un tableau de `HeroCount`.

`HeroCount` est `readonly` : pour incrémenter un compteur, on remplace l'élément du tableau (`$counts[$i] = new HeroCount($name, $count + 1);`).

Interdit : `array_count_values` et les tableaux associatifs (`$counts['Thor']`). Bonus : refais l'exercice avec un tableau associatif `nom => compteur` et compare les deux versions.

```php
public static function census(array $names): array
```

#### Lancer les tests

```bash
cd episode11/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
