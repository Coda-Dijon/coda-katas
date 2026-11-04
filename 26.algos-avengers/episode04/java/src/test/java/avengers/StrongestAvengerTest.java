package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class StrongestAvengerTest {
    @Test
    void finds_the_strongest() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };
        Avenger strongest = StrongestAvenger.strongestAvenger(team);
        assertThat(strongest).isNotNull();
        assertThat(strongest.name()).isEqualTo("Hulk");
    }

    @Test
    void handles_empty_team() {
        assertThat(StrongestAvenger.strongestAvenger(new Avenger[0])).isNull();
    }

    @Test
    void handles_single_member() {
        Avenger[] team = {new Avenger("Thor", 8000)};
        Avenger strongest = StrongestAvenger.strongestAvenger(team);
        assertThat(strongest).isNotNull();
        assertThat(strongest.name()).isEqualTo("Thor");
    }

    @Test
    void returns_first_on_tie() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Iron Man", 8000)
        };
        Avenger strongest = StrongestAvenger.strongestAvenger(team);
        assertThat(strongest).isNotNull();
        assertThat(strongest.name()).isEqualTo("Thor");
    }
}
