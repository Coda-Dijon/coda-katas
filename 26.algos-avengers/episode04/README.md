### Episode 4 : Le Détecteur du Plus Fort

Avant une mission, le Q.G. veut savoir qui envoyer en premier : le héros le plus puissant de l'équipe.

Ta mission : trouver l'Avenger ayant le plus haut niveau de puissance, et retourner un pointeur vers lui.

## Pièges
- Équipe vide : retourne `NULL`
- Un seul membre
- Deux membres avec la même puissance : retourne le premier trouvé

```c
const Avenger *strongest_avenger(const Avenger *team, int count);
```

### Compiler et exécuter

```bash
cd episode04/c
cmake -B build
cmake --build build
./build/bin/strongestAvenger
./build/bin/strongestAvenger_tests
```

Ou avec `make` :

```bash
cd episode04/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

En Java, on retourne directement l'objet `Avenger` (qui est déjà une référence, comme un pointeur), ou `null` si l'équipe est vide.

```java
public static Avenger strongestAvenger(Avenger[] team)
```

Bonus : réécris la méthode pour qu'elle retourne un `Optional<Avenger>` plutôt que `null`.

#### Compiler et exécuter

```bash
cd episode04/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

En PHP, on retourne directement l'objet `Avenger` (un objet est manipulé par référence, comme un pointeur), ou `null` si l'équipe est vide. Le `?` devant le type de retour (`?Avenger`) indique que la méthode peut retourner `null`.

```php
public static function strongestAvenger(array $team): ?Avenger
```

#### Lancer les tests

```bash
cd episode04/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
