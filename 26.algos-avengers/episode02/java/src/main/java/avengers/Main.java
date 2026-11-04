package avengers;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };

        System.out.println("Total tesseract energy: " + TesseractEnergy.totalTesseractEnergy(team));
    }
}
