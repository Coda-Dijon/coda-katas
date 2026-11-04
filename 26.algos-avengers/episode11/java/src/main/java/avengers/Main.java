package avengers;

import java.util.List;

public class Main {
    public static void main(String[] args) {
        String[] names = {"Thor", "Hulk", "Thor", "Iron Man", "Hulk", "Thor"};

        List<HeroCount> counts = AvengersCensus.census(names);

        for (HeroCount heroCount : counts) {
            System.out.println(heroCount.name() + ": " + heroCount.count());
        }
    }
}
