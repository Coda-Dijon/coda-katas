### Episode 8 : Le Cri de Guerre

Avant d'entrer en scène, chaque Avenger veut que son nom soit affiché en lettres capitales, façon cri de guerre.

**Les chaînes en C** ne sont pas un type à part : c'est un tableau de `char` qui se termine par un caractère spécial, `'\0'` (le "caractère nul"). Une boucle sur une chaîne s'arrête donc quand elle rencontre ce caractère :

```c
while (name[i] != '\0') {
    // ...
    i++;
}
```

Ta mission : transformer un nom **en place** (directement dans le tableau reçu) pour qu'il soit tout en majuscules. La fonction `toupper` de `<ctype.h>` convertit un caractère en majuscule (et ne touche pas aux caractères qui n'ont pas d'équivalent, comme l'espace).

## Pièges
- Chaîne vide
- Nom déjà en majuscules
- Nom avec un espace (ex : "Iron Man")

```c
void to_war_cry(char *name);
```

### Compiler et exécuter

```bash
cd episode08/c
cmake -B build
cmake --build build
./build/bin/warCry
./build/bin/warCry_tests
```

Ou avec `make` :

```bash
cd episode08/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

En Java, une `String` est **immuable** : on ne peut pas la modifier en place. Pour garder l'esprit de l'exercice, la méthode reçoit donc un tableau de caractères (`char[]`), qu'on obtient avec `"Iron Man".toCharArray()`. Pas de `'\0'` final en Java : la boucle s'arrête à `name.length`. `Character.toUpperCase` convertit un caractère en majuscule.

Interdit : `String.toUpperCase()`.

```java
public static void toWarCry(char[] name)
```

#### Compiler et exécuter

```bash
cd episode08/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

En PHP, une chaîne est **modifiable** caractère par caractère : `$name[$i] = 'X';`. Comme un tableau, elle est copiée quand on la passe à une fonction : le paramètre est donc passé **par référence** (`string &$name`) pour modifier la chaîne de l'appelant. Pas de `'\0'` final en PHP : la boucle s'arrête à `strlen($name)`. `strtoupper` appliqué à **un seul** caractère le met en majuscule.

Interdit : `strtoupper` sur la chaîne entière (`strtoupper($name)`).

```php
public static function toWarCry(string &$name): void
```

#### Lancer les tests

```bash
cd episode08/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
