### Episode 9 : Les Routes de l'Hyperespace
Les vaisseaux utilisent un réseau de routes hyperspatiales connectant les planètes.

Ce réseau forme un `graphe`. Tu dois vérifier si une planète est accessible depuis une autre en utilisant un parcours en profondeur (`DFS`).

Explications [ici](https://fr.wikipedia.org/wiki/Algorithme_de_parcours_en_profondeur).

**Structure du graphe :**
```typescript
export type HyperspaceNetwork = {
    [planet: string]: string[]  // planète → liste des planètes connectées
}
```

Ta mission : implémenter une recherche `DFS` pour trouver un chemin entre deux planètes.

```typescript
export function canReach(
    network: HyperspaceNetwork,
    start: string,
    destination: string
): boolean {
    // TODO: Utiliser DFS pour vérifier si destination est accessible depuis start
    return false;
}
```

### Version PHP

Le réseau est un tableau associatif : `$network['Coruscant']` donne la liste des planètes voisines. Attention, une planète inconnue n'a pas de clé : `$network['Unknown']` déclenche un warning, `$network['Unknown'] ?? []` renvoie un tableau vide.

Piège spécifique à PHP : les tableaux sont passés **par copie** aux fonctions. Si tu gardes la liste des planètes déjà visitées dans un tableau partagé entre les appels récursifs, passe-le par référence (`array &$visited`).

```php
public static function canReach(array $network, string $start, string $destination): bool
```

#### Lancer les tests

```bash
cd episode10/php
composer install   # une seule fois : installe Pest (le framework de tests)
composer test      # exécute les tests unitaires
```
