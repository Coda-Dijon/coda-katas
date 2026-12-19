package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class VisionProtocolTest {
    @Test
    void rejects_numbers_below_two() {
        assertThat(VisionProtocol.isPrime(-7)).isFalse();
        assertThat(VisionProtocol.isPrime(0)).isFalse();
        assertThat(VisionProtocol.isPrime(1)).isFalse();
    }

    @Test
    void accepts_two_the_only_even_prime() {
        assertThat(VisionProtocol.isPrime(2)).isTrue();
    }

    @Test
    void rejects_even_numbers_above_two() {
        assertThat(VisionProtocol.isPrime(4)).isFalse();
        assertThat(VisionProtocol.isPrime(100)).isFalse();
    }

    @Test
    void accepts_known_primes() {
        assertThat(VisionProtocol.isPrime(7)).isTrue();
        assertThat(VisionProtocol.isPrime(17)).isTrue();
        assertThat(VisionProtocol.isPrime(97)).isTrue();
    }

    @Test
    void rejects_known_composites() {
        assertThat(VisionProtocol.isPrime(15)).isFalse();
        assertThat(VisionProtocol.isPrime(91)).isFalse(); // 7 x 13, piège classique
    }
}
