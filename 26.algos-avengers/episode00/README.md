### Episode 0 : Avengers, Assemble !

Avant de parler algorithmes, il faut un programme qui compile et qui tourne. Un programme C minimal, c'est une fonction `main`, et au moins une instruction dedans.

Ta mission : complète `main.c` pour qu'il affiche `Avengers, assemble !` suivi d'un retour à la ligne, en utilisant `printf`.

```c
#include <stdio.h>

int main(void) {
    // TODO: afficher "Avengers, assemble !"
    return 0;
}
```

### Compiler et exécuter

```bash
cd episode00/c
cmake -B build
cmake --build build
./build/bin/avengersAssemble
```

Ou avec `make` :

```bash
cd episode00/c
make        # compile le programme
make run    # exécute le programme
make clean  # supprime le binaire
```

Il n'y a pas de test automatique ici : la vérification, c'est toi qui la fais, en lisant la sortie du programme.

### Version Java

En Java, un programme est une **classe** qui contient une méthode `public static void main(String[] args)`. L'affichage se fait avec `System.out.println`, qui ajoute le retour à la ligne tout seul.

Ta mission : complète `AvengersAssemble.java` pour qu'il affiche `Avengers, assemble !`.

```java
public class AvengersAssemble {
    public static void main(String[] args) {
        // TODO: afficher "Avengers, assemble !"
    }
}
```

Contrairement à la version C, un test est fourni : il exécute ton programme et vérifie ce qu'il affiche.

#### Compiler et exécuter

```bash
cd episode00/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```
