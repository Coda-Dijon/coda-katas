package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;
import static org.assertj.core.api.Assertions.within;

class AveragePowerTest {
    @Test
    void computes_exact_average() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 10000)
        };
        assertThat(AveragePower.averagePower(team)).isCloseTo(10000.0, within(0.0001));
    }

    @Test
    void computes_non_exact_average() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };
        assertThat(AveragePower.averagePower(team)).isCloseTo(26000.0 / 3.0, within(0.0001));
    }

    @Test
    void handles_empty_team() {
        assertThat(AveragePower.averagePower(new Avenger[0])).isCloseTo(0.0, within(0.0001));
    }

    @Test
    void handles_single_member() {
        Avenger[] team = {new Avenger("Thor", 8000)};
        assertThat(AveragePower.averagePower(team)).isCloseTo(8000.0, within(0.0001));
    }
}
