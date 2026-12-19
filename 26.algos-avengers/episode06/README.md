### Episode 6 : Le Seuil d'Alerte

Pour une mission à haut risque, seuls les héros dépassant un certain niveau de puissance peuvent être envoyés.

Ta mission : compter combien de membres de l'équipe dépassent strictement un seuil donné.

## Pièges
- Équipe vide
- Personne ne dépasse le seuil
- Tout le monde dépasse le seuil

```c
int count_above_threshold(const Avenger *team, int count, int threshold);
```

### Compiler et exécuter

```bash
cd episode06/c
cmake -B build
cmake --build build
./build/bin/alertThreshold
./build/bin/alertThreshold_tests
```

Ou avec `make` :

```bash
cd episode06/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

```java
public static int countAboveThreshold(Avenger[] team, int threshold)
```

#### Compiler et exécuter

```bash
cd episode06/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

```php
public static function countAboveThreshold(array $team, int $threshold): int
```

#### Lancer les tests

```bash
cd episode06/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
