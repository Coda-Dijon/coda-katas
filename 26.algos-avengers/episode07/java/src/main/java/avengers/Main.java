package avengers;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000),
                new Avenger("Thor", 8000)
        };

        AvengersRanking.sortByPower(team);

        for (Avenger avenger : team) {
            System.out.println(avenger.name() + ": " + avenger.power());
        }
    }
}
