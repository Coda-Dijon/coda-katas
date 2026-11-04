package avengers;

public class Main {
    public static void main(String[] args) {
        RepairStack stack = new RepairStack();

        stack.push("Mark III");
        stack.push("Mark IV");

        System.out.println("Repairing: " + stack.pop());
        System.out.println("Repairing: " + stack.pop());
    }
}
