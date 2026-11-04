### Episode 2 : Le Compteur du Tesseract

Le Tesseract a chargé chaque Avenger d'une partie de son énergie. Tu reçois l'équipe au complet.

Ta mission : calculer l'énergie totale de l'équipe.

## Pièges
- Équipe vide
- Un seul membre

```c
int total_tesseract_energy(const Avenger *team, int count);
```

### Version Java

Un tableau Java connaît sa propre taille : `team.length`. Plus besoin du paramètre `count`. Une équipe vide est un tableau de taille 0 (`new Avenger[0]`), pas `null`.

```java
public static int totalTesseractEnergy(Avenger[] team)
```

#### Compiler et exécuter

```bash
cd episode02/java
mvn test                  # exécute les tests unitaires
mvn -q compile exec:java  # exécute le programme
```
