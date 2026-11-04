package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class WarCryTest {
    @Test
    void converts_lowercase_name() {
        char[] name = "thor".toCharArray();
        WarCry.toWarCry(name);
        assertThat(new String(name)).isEqualTo("THOR");
    }

    @Test
    void converts_name_with_space() {
        char[] name = "Iron Man".toCharArray();
        WarCry.toWarCry(name);
        assertThat(new String(name)).isEqualTo("IRON MAN");
    }

    @Test
    void handles_already_uppercase() {
        char[] name = "HULK".toCharArray();
        WarCry.toWarCry(name);
        assertThat(new String(name)).isEqualTo("HULK");
    }

    @Test
    void handles_empty_string() {
        char[] name = "".toCharArray();
        WarCry.toWarCry(name);
        assertThat(new String(name)).isEmpty();
    }
}
