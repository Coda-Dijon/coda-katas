### Episode 1 : la puissance de Skywalker
Chaque Jedi peut avoir des apprentis.
Cela forme un **arbre**.

Tu dois calculer le total des midichloriens dans toute la lignée.
Tu dois utiliser la `récursivité`.

> Certains Jedi ont 0 enfant

```typescript
export type Jedi = {
    name: string
    power: number
    children: Jedi[]
}

export function skywalkerPower(root: Jedi): number {
    // TODO
    return 0;
}
```

### Version PHP

Les apprentis d'un Jedi sont dans `$jedi->children`, un tableau de `Jedi` (vide s'il n'en a pas).

```php
public static function skywalkerPower(Jedi $root): int
```

#### Lancer les tests

```bash
cd episode01/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
