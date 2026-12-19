### Episode 2 : l'arbre des planètes
Parcourir un arbre de planètes et vérifier si une planète existe.

```typescript
const galaxy: Planet = {
    name: "Coruscant",
    satellites: [
        { name: "Tatooine", satellites: [{ name: "Naboo", satellites: [] }, { name: "Alderaan", satellites: [] }] },
        { name: "Hoth", satellites: [{ name: "Dagobah", satellites: [] }, { name: "Endor", satellites: [] }] },
        { name: "Mustafar", satellites: [{ name: "Geonosis", satellites: [] }] }
    ]
}
```

### Version PHP

Compare les noms avec `===` (égalité stricte), pas avec `==`.

```php
public static function findPlanet(Planet $root, string $target): bool
```

#### Lancer les tests

```bash
cd episode02/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
