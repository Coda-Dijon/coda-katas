package avengers;

// Décompilés par JARVIS depuis le firmware du terminal de Doom.
// Fournis tels quels : ce n'est pas l'objet de l'exercice.
public class DoomHash {
    // Le hash attendu par le terminal pour ouvrir une session.
    public static final int DOOM_PASSWORD_HASH = 1286072744;

    // Hash non cryptographique (FNV-1a) utilisé par le terminal de Doom.
    // En C, le hash est un unsigned int. Java n'a pas d'entier non signé : on utilise un int,
    // les bits calculés sont exactement les mêmes.
    public static int doomHash(String candidate) {
        int hash = (int) 2166136261L;
        for (char c : candidate.toCharArray()) {
            hash ^= c & 0xFF;
            hash *= 16777619;
        }
        return hash;
    }

    // Règle appliquée par le terminal : au moins 8 caractères, une majuscule,
    // une minuscule, un chiffre, et un caractère spécial parmi ".*#@$%&".
    public static boolean matchesDoomRules(String candidate) {
        if (candidate.length() < 8) {
            return false;
        }

        boolean hasUpper = false;
        boolean hasLower = false;
        boolean hasDigit = false;
        boolean hasSpecial = false;

        for (char c : candidate.toCharArray()) {
            if (Character.isUpperCase(c)) hasUpper = true;
            else if (Character.isLowerCase(c)) hasLower = true;
            else if (Character.isDigit(c)) hasDigit = true;
            else if (".*#@$%&".indexOf(c) != -1) hasSpecial = true;
        }

        return hasUpper && hasLower && hasDigit && hasSpecial;
    }
}
