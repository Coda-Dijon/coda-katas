### Episode 7 : Le Code Sith
Les Sith utilisent des codes secrets qui se lisent de la même manière dans les deux sens (palindromes).
Ta mission : vérifier si un code est un palindrome en utilisant la `récursivité`.

**Exemples de palindromes :** "radar", "kayak", "level"

```typescript
export function isSithCode(code: string): boolean {
    // TODO: Vérifier récursivement si c'est un palindrome
    return false;
}
```

### Version PHP

`strtolower` met une chaîne en minuscules, `str_replace(' ', '', $code)` retire les espaces, et `$code[0]` / `$code[-1]` donnent le premier et le dernier caractère.

```php
public static function isSithCode(string $code): bool
```

#### Lancer les tests

```bash
cd episode07/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
