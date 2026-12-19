package avengers;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };

        System.out.println("Is Hulk present? " + (AvengersScanner.isAvengerPresent(team, "Hulk") ? "yes" : "no"));
        System.out.println("Is Loki present? " + (AvengersScanner.isAvengerPresent(team, "Loki") ? "yes" : "no"));
    }
}
