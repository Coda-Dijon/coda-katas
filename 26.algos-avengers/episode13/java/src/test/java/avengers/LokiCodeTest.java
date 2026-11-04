package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class LokiCodeTest {
    @Test
    void recognizes_a_palindrome() {
        assertThat(LokiCode.isPalindrome("radar")).isTrue();
    }

    @Test
    void rejects_a_non_palindrome() {
        assertThat(LokiCode.isPalindrome("thor")).isFalse();
    }

    @Test
    void ignores_case() {
        assertThat(LokiCode.isPalindrome("Kayak")).isTrue();
    }

    @Test
    void handles_empty_string() {
        assertThat(LokiCode.isPalindrome("")).isTrue();
    }

    @Test
    void handles_single_character() {
        assertThat(LokiCode.isPalindrome("a")).isTrue();
    }
}
