package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class InvertedMessageTest {
    @Test
    void reverses_even_length_message() {
        char[] message = "ikol".toCharArray();
        InvertedMessage.reverseMessage(message);
        assertThat(new String(message)).isEqualTo("loki");
    }

    @Test
    void reverses_odd_length_message() {
        char[] message = "toorg".toCharArray();
        InvertedMessage.reverseMessage(message);
        assertThat(new String(message)).isEqualTo("groot");
    }

    @Test
    void handles_single_character() {
        char[] message = "a".toCharArray();
        InvertedMessage.reverseMessage(message);
        assertThat(new String(message)).isEqualTo("a");
    }

    @Test
    void handles_empty_string() {
        char[] message = "".toCharArray();
        InvertedMessage.reverseMessage(message);
        assertThat(new String(message)).isEmpty();
    }
}
