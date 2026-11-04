package avengers;

public class Main {
    public static void main(String[] args) {
        System.out.println("Connexion au mainframe de Doom...");

        CrackResult result = DoomMainframe.crackDoomPassword("Avengers", 4);

        if (!result.password().isEmpty()) {
            System.out.println("🔓 Mot de passe trouvé : " + result.password() + " (en " + result.attempts() + " tentatives)");
        } else {
            System.out.println("Mot de passe introuvable dans les limites fixées (" + result.attempts() + " tentatives)");
        }
    }
}
