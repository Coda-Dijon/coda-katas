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
