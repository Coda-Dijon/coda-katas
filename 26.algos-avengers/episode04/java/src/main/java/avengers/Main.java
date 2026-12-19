package avengers;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };

        Avenger strongest = StrongestAvenger.strongestAvenger(team);
        if (strongest != null) {
            System.out.println("Strongest Avenger: " + strongest.name() + " (" + strongest.power() + ")");
        }
    }
}
