package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersScannerTest {
    @Test
    void finds_present_avenger() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };
        assertThat(AvengersScanner.isAvengerPresent(team, "Hulk")).isTrue();
    }

    @Test
    void does_not_find_absent_avenger() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };
        assertThat(AvengersScanner.isAvengerPresent(team, "Ultron")).isFalse();
    }

    @Test
    void handles_empty_team() {
        assertThat(AvengersScanner.isAvengerPresent(new Avenger[0], "Thor")).isFalse();
    }

    @Test
    void finds_last_avenger() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Loki", 6000)
        };
        assertThat(AvengersScanner.isAvengerPresent(team, "Loki")).isTrue();
    }

    @Test
    void compares_names_by_content_not_by_reference() {
        Avenger[] team = {new Avenger("Hulk", 12000)};
        String searched = new String("Hulk"); // même contenu, mais un autre objet en mémoire
        assertThat(AvengersScanner.isAvengerPresent(team, searched)).isTrue();
    }
}
