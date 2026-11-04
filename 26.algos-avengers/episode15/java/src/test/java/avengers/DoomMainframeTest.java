package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class DoomMainframeTest {
    @Test
    void finds_password_from_known_prefix() {
        CrackResult result = DoomMainframe.crackDoomPassword("Avengers", 4);

        assertThat(result.password()).isEqualTo("Avengers#92");
        assertThat(DoomHash.matchesDoomRules(result.password())).isTrue();
    }

    @Test
    void returns_no_password_when_suffix_too_short() {
        CrackResult result = DoomMainframe.crackDoomPassword("Avengers", 2);

        assertThat(result.password()).isEmpty();
    }

    @Test
    void counts_only_candidates_that_respect_the_rules() {
        CrackResult result = DoomMainframe.crackDoomPassword("Avengers", 4);

        assertThat(result.attempts())
                .isPositive()
                .isLessThan(1_000_000); // le préfixe doit réduire l'espace, pas l'exploser
    }
}
