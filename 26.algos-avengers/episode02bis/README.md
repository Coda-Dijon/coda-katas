### Episode 2 bis : Le Protocole de Vision

Vision protège l'accès aux salles sensibles du QG avec des codes numériques. D'après lui, un code n'est vraiment difficile à deviner par force brute que s'il s'agit d'un **nombre premier** : un entier supérieur à 1, divisible uniquement par 1 et par lui-même.

Ta mission : implémenter `is_prime`, qui dit si un code est premier ou non.

## Pièges
- `0`, `1` et les nombres négatifs ne sont jamais premiers
- `2` est premier — c'est le seul nombre premier pair
- Inutile de tester tous les diviseurs jusqu'à `n` : s'arrêter dès que le diviseur testé dépasse la racine carrée de `n` suffit (si `n` a un diviseur plus grand que sa racine carrée, il en a forcément un plus petit aussi)

```c
bool is_prime(int n);
```

### Compiler et exécuter

```bash
cd episode02bis/c
cmake -B build
cmake --build build
./build/bin/visionProtocol
./build/bin/visionProtocol_tests
```

Ou avec `make` :

```bash
cd episode02bis/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

```java
public static boolean isPrime(int n)
```

#### Compiler et exécuter

```bash
cd episode02bis/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

Piège spécifique à PHP : compare avec `===` (`$n % $i === 0`). Avec `==`, PHP convertit les types avant de comparer, ce qui réserve des surprises dans les épisodes suivants.

```php
public static function isPrime(int $n): bool
```

#### Lancer les tests

```bash
cd episode02bis/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
