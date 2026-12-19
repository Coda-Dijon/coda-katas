package avengers;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };

        System.out.println("Avengers above 7000: " + AlertThreshold.countAboveThreshold(team, 7000));
    }
}
