### Episode 0 : les Midichloriens
Chaque Jedi a un nombre de midichloriens.

Tu reçois une **liste simple** de Jedi.
Ta mission : calculer le total.

## Pièges
- Tableau vide
- Un seul élément

```typescript
it("sums all midichlorians", () => {
    expect(totalMidichlorians([
        { name: "Luke", midichlorians: 8000 },
        { name: "Yoda", midichlorians: 12000 }
    ])).toBe(20000);
});
```

### Version PHP

Un Jedi est un objet `Jedi` (fourni) avec deux propriétés publiques : `$jedi->name` et `$jedi->midichlorians`. La taille d'un tableau s'obtient avec `count($jedis)`.

```php
public static function totalMidichlorians(array $jedis): int
```

#### Lancer les tests

```bash
cd episode00/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
