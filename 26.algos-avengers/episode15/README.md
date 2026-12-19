### Episode 15 : Le Mainframe de Doom

Les armures sont réparées, l'équipe est prête. Il ne reste plus qu'une chose à faire : s'introduire dans le mainframe du Docteur Doom avant la fin du compte à rebours.

JARVIS a décompilé deux fonctions du firmware du terminal de Doom avant que la connexion ne tombe : `doom_hash`, qui calcule une empreinte à partir d'un mot de passe, et `matches_doom_rules`, qui vérifie qu'un mot de passe respecte le format attendu (au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial parmi `.*#@$%&`). Le terminal attend un mot de passe dont le hash vaut exactement `DOOM_PASSWORD_HASH`.

Un hash ne se "dé-hash" pas : ces deux informations ne donnent pas le mot de passe, seulement un moyen de **vérifier** un candidat. Il faut donc essayer des candidats un par un, ne garder que ceux qui respectent `matches_doom_rules`, et comparer leur hash à `DOOM_PASSWORD_HASH`. C'est une attaque par force brute.

Les carnets de Doom laissent un indice : par arrogance, il a choisi un mot de passe qui commence par `"Avengers"`, le nom de ses ennemis. Ce préfixe réduit énormément l'espace de recherche — sans lui, même avec l'alphabet d'une soixantaine de caractères du terminal, deviner les onze caractères du mot de passe prendrait des milliers d'années.

Ta mission : compléter `crack_doom_password`. Pour chaque longueur de suffixe de `0` à `max_suffix_length`, essayer tous les suffixes possibles sur l'alphabet du terminal (déjà fourni dans `doomMainframe.c`), les ajouter au `prefix`, ne garder que les candidats qui respectent `matches_doom_rules`, et calculer leur hash avec `doom_hash`. Dès qu'un candidat correspond à `DOOM_PASSWORD_HASH`, le retourner avec le nombre de tentatives effectuées.

## Pièges
- Toujours vérifier `matches_doom_rules` *avant* de calculer le hash : le filtrage est quasi gratuit, le hash a un coût
- Un suffixe de longueur `n` sur un alphabet de taille `k` compte `k^n` combinaisons : pas besoin de générer des chaînes une par une et de les comparer par ailleurs, un compteur qui avance chiffre par chiffre dans la base `k` (comme compter en base 10, mais avec `k` symboles) suffit pour les énumérer toutes
- Si rien n'est trouvé dans les bornes fixées, retourner `attempts` avec un `password` vide (`""`)

```c
CrackResult crack_doom_password(const char *prefix, int max_suffix_length);
```

### Compiler et exécuter

```bash
cd episode15/c
cmake -B build
cmake --build build
./build/bin/doomMainframe
./build/bin/doomMainframe_tests
```

Ou avec `make` :

```bash
cd episode15/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

`DoomHash` (fourni) contient `doomHash`, `matchesDoomRules` et `DOOM_PASSWORD_HASH`. Java n'a pas d'entier non signé : le hash est un `int`, mais les bits calculés sont exactement les mêmes qu'en C.

Le compteur en base `k` se représente bien avec un `int[] digits` (un "chiffre" par caractère du suffixe), et un `StringBuilder` permet de construire chaque candidat.

```java
public static CrackResult crackDoomPassword(String prefix, int maxSuffixLength)
```

#### Compiler et exécuter

```bash
cd episode15/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

`DoomHash` (fourni) contient `doomHash`, `matchesDoomRules` et `DOOM_PASSWORD_HASH`. Un `int` PHP fait 64 bits : le hash est ramené sur 32 bits avec `& 0xFFFFFFFF`, ce qui donne exactement les mêmes bits qu'en C.

Une chaîne se construit par concaténation (`$prefix . $suffix`), `self::ALPHABET[$i]` donne le `i`-ème caractère de l'alphabet, et `intdiv` fait une division entière (utile pour compter en base `k`).

```php
public static function crackDoomPassword(string $prefix, int $maxSuffixLength): CrackResult
```

#### Lancer les tests

```bash
cd episode15/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
