package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersCensusTest {
    @Test
    void counts_occurrences_keeping_order() {
        String[] names = {"Thor", "Hulk", "Thor", "Iron Man", "Hulk", "Thor"};

        assertThat(AvengersCensus.census(names)).containsExactly(
                new HeroCount("Thor", 3),
                new HeroCount("Hulk", 2),
                new HeroCount("Iron Man", 1)
        );
    }

    @Test
    void handles_empty_list() {
        assertThat(AvengersCensus.census(new String[0])).isEmpty();
    }

    @Test
    void handles_single_name_repeated() {
        String[] names = {"Thor", "Thor", "Thor"};

        assertThat(AvengersCensus.census(names)).containsExactly(new HeroCount("Thor", 3));
    }
}
