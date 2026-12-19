### Episode 9 : Le Message Inversé

Loki a intercepté un message et l'a inversé pour brouiller les pistes. Il faut le remettre à l'endroit.

Ta mission : inverser une chaîne **en place**, en échangeant les caractères depuis les deux extrémités vers le centre (le même principe d'échange que pour le tri de l'épisode 7, mais sur des `char` plutôt que des `Avenger`).

Il te faut d'abord connaître la longueur de la chaîne — `strlen` (de `<string.h>`) te la donne sans compter le `'\0'` final.

## Pièges
- Chaîne vide
- Un seul caractère
- Longueur paire et longueur impaire

```c
void reverse_message(char *message);
```

### Compiler et exécuter

```bash
cd episode09/c
cmake -B build
cmake --build build
./build/bin/invertedMessage
./build/bin/invertedMessage_tests
```

Ou avec `make` :

```bash
cd episode09/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

Comme pour l'épisode 8, la chaîne est un `char[]` modifiable en place. Sa longueur est `message.length` (pas besoin de `strlen`).

Interdit : `StringBuilder.reverse()`.

```java
public static void reverseMessage(char[] message)
```

#### Compiler et exécuter

```bash
cd episode09/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

Comme pour l'épisode 8, la chaîne est passée par référence et modifiée en place. Sa longueur est `strlen($message)`.

Interdit : `strrev`.

```php
public static function reverseMessage(string &$message): void
```

#### Lancer les tests

```bash
cd episode09/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
