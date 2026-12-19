package avengers;

public class Main {
    public static void main(String[] args) {
        int[] codes = {1, 2, 4, 7, 15, 17};

        for (int code : codes) {
            if (VisionProtocol.isPrime(code)) {
                System.out.println("Code " + code + " : accès autorisé par Vision");
            } else {
                System.out.println("Code " + code + " : accès refusé par Vision");
            }
        }
    }
}
