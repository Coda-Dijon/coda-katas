### Episode 4 : L'Unicité de la Force
Dans l'Ordre Jedi, chaque nom de Jedi doit être unique. Malheureusement, les archives ont été corrompues et contiennent des doublons.

Ta mission : éliminer les doublons et retourner la liste des noms uniques de Jedi.

```typescript
export function uniqueJediNames(names: string[]): string[] {
    return [];
}
```

### Version PHP

Piège spécifique à PHP : un tableau PHP garde ses clés. Si tu retires des éléments, `['Luke', 'Yoda', 'Obi-Wan']` peut devenir `[0 => 'Luke', 1 => 'Yoda', 3 => 'Obi-Wan']`, qui n'est **pas** égal à la liste attendue. `array_values` renumérote les clés à partir de 0.

```php
public static function uniqueJediNames(array $names): array
```

#### Lancer les tests

```bash
cd episode04/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
