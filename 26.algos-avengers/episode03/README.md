### Episode 3 : Le Scanner des Vengeurs

Le Q.G. veut savoir si un héros donné fait partie de l'équipe présente.

Ta mission : vérifier si un nom donné figure dans l'équipe.

## Pièges
- Équipe vide
- Le héros recherché n'existe pas
- Le héros recherché est le dernier de la liste

```c
bool is_avenger_present(const Avenger *team, int count, const char *name);
```

### Compiler et exécuter

```bash
cd episode03/c
cmake -B build
cmake --build build
./build/bin/avengersScanner
./build/bin/avengersScanner_tests
```

Ou avec `make` :

```bash
cd episode03/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Piège spécifique à Java : on compare deux chaînes avec `equals`, **jamais** avec `==` (l'équivalent de `strcmp` en C). `==` compare les adresses en mémoire, pas le contenu : deux chaînes identiques peuvent être deux objets différents. Un test supplémentaire (`compares_names_by_content_not_by_reference`) vérifie justement ce cas.

```java
public static boolean isAvengerPresent(Avenger[] team, String name)
```

#### Compiler et exécuter

```bash
cd episode03/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```
