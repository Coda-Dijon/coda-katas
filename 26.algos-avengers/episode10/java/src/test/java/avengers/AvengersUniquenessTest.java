package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersUniquenessTest {
    @Test
    void removes_duplicates_keeping_order() {
        String[] names = {"Thor", "Hulk", "Thor", "Iron Man", "Hulk"};

        assertThat(AvengersUniqueness.uniqueAvengerNames(names)).containsExactly("Thor", "Hulk", "Iron Man");
    }

    @Test
    void handles_empty_list() {
        assertThat(AvengersUniqueness.uniqueAvengerNames(new String[0])).isEmpty();
    }

    @Test
    void handles_no_duplicates() {
        String[] names = {"Thor", "Hulk", "Iron Man"};

        assertThat(AvengersUniqueness.uniqueAvengerNames(names)).containsExactly("Thor", "Hulk", "Iron Man");
    }

    @Test
    void handles_only_duplicates() {
        String[] names = {"Thor", "Thor", "Thor"};

        assertThat(AvengersUniqueness.uniqueAvengerNames(names)).containsExactly("Thor");
    }
}
