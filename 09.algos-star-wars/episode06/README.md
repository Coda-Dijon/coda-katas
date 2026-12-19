### Episode 6 : La Séquence des Clones
Les clones sont produits selon une séquence mathématique ancienne : la `suite de Fibonacci`.

> Chaque génération de clones = somme des deux générations précédentes.

Ta mission : générer les `n` premiers nombres de la séquence de Fibonacci.

**Séquence :** 0, 1, 1, 2, 3, 5, 8, 13, 21, 34...

```typescript
export function cloneSequence(n: number): number[] {
    return [];
}
```

### Version PHP

```php
public static function cloneSequence(int $n): array
```

#### Lancer les tests

```bash
cd episode06/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
