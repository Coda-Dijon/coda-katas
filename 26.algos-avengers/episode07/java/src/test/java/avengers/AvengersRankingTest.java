package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersRankingTest {
    @Test
    void sorts_by_ascending_power() {
        Avenger[] team = {
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000),
                new Avenger("Thor", 8000)
        };
        AvengersRanking.sortByPower(team);

        assertThat(team).extracting(Avenger::name).containsExactly("Iron Man", "Thor", "Hulk");
    }

    @Test
    void handles_already_sorted() {
        Avenger[] team = {
                new Avenger("Iron Man", 6000),
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };
        AvengersRanking.sortByPower(team);

        assertThat(team).extracting(Avenger::name).containsExactly("Iron Man", "Thor", "Hulk");
    }

    @Test
    void handles_single_member() {
        Avenger[] team = {new Avenger("Thor", 8000)};
        AvengersRanking.sortByPower(team);

        assertThat(team).extracting(Avenger::name).containsExactly("Thor");
    }

    @Test
    void handles_equal_power() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Iron Man", 8000)
        };
        AvengersRanking.sortByPower(team);

        assertThat(team).extracting(Avenger::power).containsExactly(8000, 8000);
    }
}
