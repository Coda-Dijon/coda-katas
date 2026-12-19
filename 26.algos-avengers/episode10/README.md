### Episode 10 : L'Unicité des Vengeurs

Le planning de la prochaine mission contient des doublons : certains héros ont été appelés deux fois par erreur. Il faut nettoyer la liste.

**Le problème : comment retourner une liste en C ?** En C, une fonction ne peut retourner qu'**une seule valeur**. Pour "retourner" une liste de taille variable, l'astuce est de demander à l'appelant de fournir un tableau déjà alloué (`out`), que la fonction va **remplir**, et de retourner le **nombre d'éléments écrits** :

```c
int unique_avenger_names(const char **names, int count, const char **out);
```

Ta mission : écrire dans `out` les noms de `names` sans doublon, **en conservant l'ordre d'apparition**, et retourner le nombre de noms écrits. Le tableau `out` est déjà assez grand pour contenir tous les éléments de `names` — tu n'as pas besoin d'allouer de mémoire.

## Pièges
- Liste vide
- Aucun doublon
- Que des doublons (le même nom répété)

```c
int unique_avenger_names(const char **names, int count, const char **out);
```

### Compiler et exécuter

```bash
cd episode10/c
cmake -B build
cmake --build build
./build/bin/avengersUniqueness
./build/bin/avengersUniqueness_tests
```

Ou avec `make` :

```bash
cd episode10/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

**En Java, une méthode peut retourner une liste.** Plus besoin de l'astuce du tableau `out` : on crée une `ArrayList`, qui grandit toute seule à chaque `add`, et on la retourne.

Interdit : `Set`, `stream().distinct()` et `list.contains(...)`. Écris la recherche toi-même (souviens-toi de l'épisode 3, et de `equals`).

```java
public static List<String> uniqueAvengerNames(String[] names)
```

#### Compiler et exécuter

```bash
cd episode10/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

**En PHP, une méthode peut retourner un tableau.** Plus besoin de l'astuce du tableau `out` : on part d'un tableau vide, `$unique[] = $name;` ajoute un élément à la fin, et on le retourne.

Interdit : `array_unique`, `in_array`, `array_search` et `array_flip`. Écris la recherche toi-même (souviens-toi de l'épisode 3, et de `===`).

```php
public static function uniqueAvengerNames(array $names): array
```

#### Lancer les tests

```bash
cd episode10/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
