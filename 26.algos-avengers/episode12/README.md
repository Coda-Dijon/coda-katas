### Episode 12 : La Séquence des Particules Pym

Quand Ant-Man active ses particules Pym, leur nombre suit une croissance bien particulière : chaque valeur est la somme des deux précédentes (comme la suite de Fibonacci), en commençant par `0` et `1`.

Ta mission : écrire dans `out` les `n` premiers termes de cette suite (`0, 1, 1, 2, 3, 5, 8, 13, ...`).

## Pièges
- `n = 0` : rien à écrire
- `n = 1` : juste `0`

```c
void pym_sequence(int n, long *out);
```

### Compiler et exécuter

```bash
cd episode12/c
cmake -B build
cmake --build build
./build/bin/pymSequence
./build/bin/pymSequence_tests
```

Ou avec `make` :

```bash
cd episode12/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

En Java, un tableau peut être créé avec une taille connue seulement à l'exécution (`new long[n]`) : la méthode crée le tableau et le retourne, plus besoin de `out`.

```java
public static long[] pymSequence(int n)
```

Bonus : pourquoi un `long` et pas un `int` ? Essaie avec `n = 50`.

#### Compiler et exécuter

```bash
cd episode12/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

En PHP, un tableau grandit tout seul (`$sequence[] = $term;`) : la méthode crée le tableau et le retourne, plus besoin de `out`.

Bonus : un `int` PHP fait 64 bits, comme un `long` Java. Que se passe-t-il avec `n = 100` ? Regarde le type des derniers termes avec `var_dump`.

```php
public static function pymSequence(int $n): array
```

#### Lancer les tests

```bash
cd episode12/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
