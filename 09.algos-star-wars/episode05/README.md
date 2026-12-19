### Episode 5 : Le Recensement Galactique
Le Sénat Galactique doit compter combien de fois chaque planète apparaît dans les rapports de voyage.
Ta mission : compter les occurrences de chaque planète.

```typescript
export function countPlanets(planets: string[]): Record<string, number> {
    return {};
}
```

### Version PHP

En PHP, un tableau peut être **associatif** : ses clés sont des chaînes. C'est l'équivalent du `Record<string, number>` TypeScript : `['Tatooine' => 3, 'Hoth' => 2]`.

Bonus : regarde ce que fait `array_count_values`, puis compare avec ta version.

```php
public static function countPlanets(array $planets): array
```

#### Lancer les tests

```bash
cd episode05/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
