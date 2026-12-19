### Episode 8 : La Transmission Droïde
Les droïdes communiquent en utilisant une suite pour `crypter` leurs messages.

Exemples :
```text
1
11
21
1211
111221
312211
13112221
1113213211
31131211131221
...
```

Ta mission :
- comprendre cette `suite`
- générer le n-ième terme

```typescript
export function droidTransmission(n: number): string {
    // TODO: Générer le n-ième terme
    return "";
}
```

### Version PHP

En PHP, on concatène deux chaînes avec `.` (et pas `+`) : `$result .= $count . $digit;`.

```php
public static function droidTransmission(int $n): string
```

#### Lancer les tests

```bash
cd episode08/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
