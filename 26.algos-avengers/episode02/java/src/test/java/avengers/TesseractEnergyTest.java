package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class TesseractEnergyTest {
    @Test
    void sums_all_energy() {
        Avenger[] team = {
                new Avenger("Thor", 8000),
                new Avenger("Hulk", 12000)
        };
        assertThat(TesseractEnergy.totalTesseractEnergy(team)).isEqualTo(20000);
    }

    @Test
    void handles_empty_team() {
        assertThat(TesseractEnergy.totalTesseractEnergy(new Avenger[0])).isZero();
    }

    @Test
    void handles_single_member() {
        Avenger[] team = {new Avenger("Thor", 8000)};
        assertThat(TesseractEnergy.totalTesseractEnergy(team)).isEqualTo(8000);
    }
}
