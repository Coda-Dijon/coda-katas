package avengers;

import java.util.Locale;

public class Main {
    public static void main(String[] args) {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };

        System.out.println(String.format(Locale.ROOT, "Average power: %.2f", AveragePower.averagePower(team)));
    }
}
