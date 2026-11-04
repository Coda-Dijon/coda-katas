package avengers;

public class Main {
    public static void main(String[] args) {
        char[] message = "ikol".toCharArray();

        InvertedMessage.reverseMessage(message);
        System.out.println(new String(message));
    }
}
