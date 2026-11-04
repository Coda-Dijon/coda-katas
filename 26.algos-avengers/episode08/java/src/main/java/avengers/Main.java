package avengers;

public class Main {
    public static void main(String[] args) {
        char[] name = "Iron Man".toCharArray();

        WarCry.toWarCry(name);
        System.out.println(new String(name));
    }
}
