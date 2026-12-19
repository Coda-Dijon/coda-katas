### Episode 1 : L'Appel des Vengeurs

Nick Fury envoie son message à un groupe de héros, en passant leurs noms directement en ligne de commande.

En C, `main` peut recevoir ce qui a été tapé après le nom du programme :

```c
int main(int argc, char *argv[])
```

- `argc` est le nombre total d'arguments, **le nom du programme compris** (`argv[0]`).
- `argv[1]`, `argv[2]`, ... sont les arguments passés par l'utilisateur.

Ta mission : pour chaque héros passé en argument (donc à partir de `argv[1]`), afficher `<nom> a répondu à l'appel !`.

```c
#include <stdio.h>

int main(int argc, char *argv[]) {
    // TODO: pour chaque argument reçu (hors argv[0]), afficher "<nom> a répondu à l'appel !"
    return 0;
}
```

### Compiler et exécuter

```bash
cd episode01/c
cmake -B build
cmake --build build
./build/bin/avengersCall Thor Hulk "Iron Man"
```

Ou avec `make` (les arguments passent par la variable `ARGS`) :

```bash
cd episode01/c
make                                   # compile le programme
make run ARGS='Thor Hulk "Iron Man"'   # exécute le programme avec des arguments
make clean                             # supprime le binaire
```

Sortie attendue :
```
Thor a répondu à l'appel !
Hulk a répondu à l'appel !
Iron Man a répondu à l'appel !
```

Essaie aussi sans aucun argument : le programme ne doit rien afficher (ni planter).

Comme pour l'épisode 0, pas de test automatique : vérifie en lançant le programme avec différents arguments.

### Version Java

Pièges spécifiques à Java : `args` ne contient **pas** le nom du programme. `args[0]` est donc directement le premier héros, et `args.length` le nombre de héros reçus.

```java
public static void main(String[] args)
```

#### Compiler et exécuter

```bash
cd episode01/java
mvn test                                                 # exécute les tests unitaires
mvn -q compile exec:java -Dexec.args="Thor Hulk 'Iron Man'"  # exécute le programme avec des arguments
mvn -q compile exec:java                                 # sans argument : rien ne doit s'afficher
```

### Version PHP

Comme en C (et contrairement à Java), `$argv[0]` contient le **nom du script** (`main.php`). Le premier héros est donc `$argv[1]`, et `count($argv)` joue le rôle de `argc`.

Dans une chaîne entre guillemets doubles, PHP remplace les variables par leur valeur : `"{$argv[1]} a répondu à l'appel !"`.

```php
public static function main(array $argv): void
```

#### Lancer les tests

```bash
cd episode01/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php Thor Hulk 'Iron Man'  # exécute le programme avec des arguments
php main.php       # sans argument : rien ne doit s'afficher
```
