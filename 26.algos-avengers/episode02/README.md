### Episode 2 : Le Compteur du Tesseract

Le Tesseract a chargé chaque Avenger d'une partie de son énergie. Tu reçois l'équipe au complet.

Ta mission : calculer l'énergie totale de l'équipe.

## Pièges
- Équipe vide
- Un seul membre

```c
int total_tesseract_energy(const Avenger *team, int count);
```

### Compiler et exécuter

```bash
cd episode02/c
cmake -B build
cmake --build build
./build/bin/tesseractEnergy
./build/bin/tesseractEnergy_tests
```

Ou avec `make` :

```bash
cd episode02/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Un tableau Java connaît sa propre taille : `team.length`. Plus besoin du paramètre `count`. Une équipe vide est un tableau de taille 0 (`new Avenger[0]`), pas `null`.

```java
public static int totalTesseractEnergy(Avenger[] team)
```

#### Compiler et exécuter

```bash
cd episode02/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

Un tableau PHP connaît sa propre taille : `count($team)`. Plus besoin du paramètre `count`. Une équipe vide est un tableau vide (`[]`). Chaque `Avenger` (fourni) a deux propriétés publiques : `$avenger->name` et `$avenger->power`.

```php
public static function totalTesseractEnergy(array $team): int
```

#### Lancer les tests

```bash
cd episode02/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
