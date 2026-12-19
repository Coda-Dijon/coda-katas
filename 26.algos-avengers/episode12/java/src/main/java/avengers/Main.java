package avengers;

public class Main {
    public static void main(String[] args) {
        long[] sequence = PymSequence.pymSequence(8);

        for (long term : sequence) {
            System.out.print(term + " ");
        }
        System.out.println();
    }
}
