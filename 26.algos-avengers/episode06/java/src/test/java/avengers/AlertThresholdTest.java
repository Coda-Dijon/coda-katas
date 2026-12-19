package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class AlertThresholdTest {
    @Test
    void counts_members_above_threshold() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000),
                new Avenger("Iron Man", 6000)
        };
        assertThat(AlertThreshold.countAboveThreshold(team, 7000)).isEqualTo(2);
    }

    @Test
    void handles_empty_team() {
        assertThat(AlertThreshold.countAboveThreshold(new Avenger[0], 1000)).isZero();
    }

    @Test
    void handles_nobody_above() {
        Avenger[] team = {
                new Avenger("Hawkeye", 3000),
                new Avenger("Black Widow", 3500)
        };
        assertThat(AlertThreshold.countAboveThreshold(team, 9000)).isZero();
    }

    @Test
    void handles_everybody_above() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };
        assertThat(AlertThreshold.countAboveThreshold(team, 1000)).isEqualTo(2);
    }
}
