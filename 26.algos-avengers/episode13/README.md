### Episode 13 : Le Code Secret de Loki

Loki communique avec ses alliés via des codes qui se lisent de la même manière dans les deux sens : des palindromes (ex : "kayak", "radar").

**La récursivité**, c'est une fonction qui s'appelle elle-même, avec un **cas de base** qui arrête les appels (sinon elle ne s'arrête jamais). Pour vérifier un palindrome :
- Si la chaîne a 0 ou 1 caractère restant à comparer → c'est un palindrome (cas de base).
- Sinon, si le premier et le dernier caractère restants sont différents → ce n'est pas un palindrome.
- Sinon → la réponse est la même que pour la chaîne **sans son premier et son dernier caractère** (appel récursif).

Ta mission : écrire `is_palindrome` en utilisant la récursivité, en ignorant la casse (majuscules/minuscules). `tolower` (de `<ctype.h>`) convertit un caractère en minuscule.

## Pièges
- Chaîne vide : palindrome par convention
- Un seul caractère : toujours un palindrome
- Casse mélangée (ex : "Kayak")

```c
bool is_palindrome(const char *text);
```

### Compiler et exécuter

```bash
cd episode13/c
cmake -B build
cmake --build build
./build/bin/lokiCode
./build/bin/lokiCode_tests
```

Ou avec `make` :

```bash
cd episode13/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Couper le premier et le dernier caractère d'une `String` crée une nouvelle chaîne à chaque appel. Plus simple : une méthode récursive privée qui travaille sur deux indices, `left` et `right`, qui se rapprochent à chaque appel. `text.charAt(i)` donne un caractère, `Character.toLowerCase` le met en minuscule.

```java
public static boolean isPalindrome(String text)
```

#### Compiler et exécuter

```bash
cd episode13/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

Couper le premier et le dernier caractère d'une chaîne (`substr`) crée une nouvelle chaîne à chaque appel. Plus simple : une méthode récursive privée qui travaille sur deux indices, `$left` et `$right`, qui se rapprochent à chaque appel. `$text[$i]` donne un caractère, `strtolower` le met en minuscule.

```php
public static function isPalindrome(string $text): bool
```

#### Lancer les tests

```bash
cd episode13/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
