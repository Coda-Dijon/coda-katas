package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class PymSequenceTest {
    @Test
    void generates_first_eight_terms() {
        assertThat(PymSequence.pymSequence(8)).containsExactly(0, 1, 1, 2, 3, 5, 8, 13);
    }

    @Test
    void handles_zero_terms() {
        assertThat(PymSequence.pymSequence(0)).isEmpty();
    }

    @Test
    void handles_one_term() {
        assertThat(PymSequence.pymSequence(1)).containsExactly(0);
    }

    @Test
    void handles_two_terms() {
        assertThat(PymSequence.pymSequence(2)).containsExactly(0, 1);
    }
}
