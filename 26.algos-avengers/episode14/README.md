### Episode 14 : La Pile de Réparation de Stark

Les armures d'Iron Man abîmées s'empilent dans l'atelier de Tony Stark. La dernière déposée est la première réparée : c'est une **pile** (LIFO — *Last In, First Out*).

**Dernière notion C de la série : la mémoire dynamique.** Jusqu'ici, toutes les données tenaient dans des tableaux de taille fixe. Une pile, elle, doit pouvoir vivre au-delà de la fonction qui la crée. En C, on utilise `malloc` pour réserver de la mémoire qui survit à la fin de la fonction, et `free` pour la rendre quand on n'en a plus besoin — sinon elle reste réservée pour rien (une fuite mémoire).

D'où le couple `create`/`destroy` :
```c
RepairStack *stack = repair_stack_create();  // malloc à l'intérieur
// ... utilisation ...
repair_stack_destroy(stack);                 // free à l'intérieur
```

Ta mission : implémenter la pile.
- `repair_stack_create` alloue une nouvelle pile vide.
- `repair_stack_push` ajoute une armure au sommet.
- `repair_stack_pop` retire et retourne l'armure du sommet (ou `NULL` si la pile est vide).
- `repair_stack_destroy` libère la mémoire de la pile.

## Pièges
- `pop` sur une pile vide retourne `NULL`, ne plante pas
- Plusieurs `push` suivis de plusieurs `pop` : le dernier entré doit être le premier sorti

```c
RepairStack *repair_stack_create(void);
void repair_stack_destroy(RepairStack *stack);
void repair_stack_push(RepairStack *stack, const char *suit_name);
const char *repair_stack_pop(RepairStack *stack);
```

### Compiler et exécuter

```bash
cd episode14/c
cmake -B build
cmake --build build
./build/bin/repairStack
./build/bin/repairStack_tests
```

Ou avec `make` :

```bash
cd episode14/c
make        # compile le programme et les tests
make run    # exécute le programme
make test   # exécute les tests unitaires
make clean  # supprime les binaires
```

### Version Java

**Pas de `malloc` ni de `free` en Java.** `new RepairStack()` réserve la mémoire, et le *ramasse-miettes* (garbage collector) la libère tout seul quand plus personne n'utilise la pile. Pas besoin de `create` ni de `destroy` : le constructeur remplace `create`, et `destroy` disparaît.

La pile est une **classe** dont les champs (`items`, `count`) sont `private` : de l'extérieur, on ne peut l'utiliser que via `push` et `pop`. C'est le même principe que la `struct` cachée dans le `.c` en C.

Interdit : `java.util.Stack` et `ArrayDeque`.

```java
public void push(String suitName)
public String pop()   // null si la pile est vide
```

Bonus : que se passe-t-il au 17ᵉ `push` ? Fais grandir le tableau quand il est plein.

#### Compiler et exécuter

```bash
cd episode14/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```

### Version PHP

**Pas de `malloc` ni de `free` en PHP.** `new RepairStack()` réserve la mémoire, et PHP la libère tout seul quand plus personne n'utilise la pile. Pas besoin de `create` ni de `destroy` : le constructeur remplace `create`, et `destroy` disparaît.

La pile est une **classe** dont les propriétés (`$items`, `$count`) sont `private` : de l'extérieur, on ne peut l'utiliser que via `push` et `pop`. C'est le même principe que la `struct` cachée dans le `.c` en C.

Interdit : `SplStack`, `array_push` et `array_pop`. Garde le compteur `$count` et travaille avec les indices.

```php
public function push(string $suitName): void
public function pop(): ?string   // null si la pile est vide
```

#### Lancer les tests

```bash
cd episode14/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
php main.php       # exécute le programme
```
