package avengers;

import java.util.List;

public class Main {
    public static void main(String[] args) {
        String[] names = {"Thor", "Hulk", "Thor", "Iron Man", "Hulk"};

        List<String> unique = AvengersUniqueness.uniqueAvengerNames(names);

        for (String name : unique) {
            System.out.println(name);
        }
    }
}
