### Episode 5 : La Moyenne de Puissance du Groupe

Le S.H.I.E.L.D. veut évaluer le niveau moyen de puissance d'une équipe avant de l'envoyer en mission.

Ta mission : calculer la puissance moyenne de l'équipe.

## Pièges
- Équipe vide : retourne `0.0` (pas de division par zéro)
- Un seul membre

```c
double average_power(const Avenger *team, int count);
```

### Compiler et exécuter

```bash
cd episode05/c
cmake -B build
cmake --build build
./build/bin/averagePower
./build/bin/averagePower_tests
```

Ou avec `make` :

```bash
cd episode05/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Piège spécifique à Java (et au C !) : la division de deux `int` donne un `int`. `26000 / 3` vaut `8666`, pas `8666.67`. Il faut convertir en `double` avant de diviser.

```java
public static double averagePower(Avenger[] team)
```

#### Compiler et exécuter

```bash
cd episode05/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```
