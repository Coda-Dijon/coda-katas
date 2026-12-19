### Episode 7 : Le Classement des Vengeurs

Pour le prochain tableau d'affichage du Q.G., l'équipe doit être triée du plus faible au plus fort.

Ta mission : trier le tableau d'Avengers par puissance croissante, **en place** (le tableau passé en paramètre doit être modifié directement).

Un tableau se trie en comparant les éléments deux à deux et en les échangeant s'ils sont dans le mauvais ordre :

```c
void swap(Avenger *a, Avenger *b) {
    Avenger tmp = *a;
    *a = *b;
    *b = tmp;
}
```

## Pièges
- Tableau déjà trié
- Un seul membre
- Deux membres avec la même puissance

```c
void sort_by_power(Avenger *team, int count);
```

### Compiler et exécuter

```bash
cd episode07/c
cmake -B build
cmake --build build
./build/bin/avengersRanking
./build/bin/avengersRanking_tests
```

Ou avec `make` :

```bash
cd episode07/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Un tableau passé à une méthode Java n'est pas copié : la méthode modifie directement le tableau de l'appelant, c'est donc bien un tri **en place**. L'échange se fait avec les indices :

```java
private static void swap(Avenger[] team, int i, int j) {
    Avenger tmp = team[i];
    team[i] = team[j];
    team[j] = tmp;
}
```

Interdit : `Arrays.sort`, c'est justement ce que tu es en train d'écrire.

```java
public static void sortByPower(Avenger[] team)
```

#### Compiler et exécuter

```bash
cd episode07/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

Piège spécifique à PHP : un tableau passé à une fonction est **copié** (contrairement à Java). Pour trier le tableau de l'appelant **en place**, le paramètre est passé **par référence** avec `&` : `array &$team`. Essaie de retirer le `&` et relance les tests pour voir la différence.

L'échange se fait avec les indices, sur un tableau lui aussi passé par référence :

```php
private static function swap(array &$team, int $i, int $j): void
{
    $tmp = $team[$i];
    $team[$i] = $team[$j];
    $team[$j] = $tmp;
}
```

Interdit : `sort`, `usort` et leurs cousins, c'est justement ce que tu es en train d'écrire.

```php
public static function sortByPower(array &$team): void
```

#### Lancer les tests

```bash
cd episode07/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
