package avengers;

import org.junit.jupiter.api.Test;

import java.io.ByteArrayOutputStream;
import java.io.PrintStream;
import java.nio.charset.StandardCharsets;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersCallTest {
    @Test
    void prints_one_line_per_hero() {
        assertThat(outputOf(() -> AvengersCall.main(new String[]{"Thor", "Hulk", "Iron Man"})))
                .isEqualToNormalizingNewlines("""
                        Thor a répondu à l'appel !
                        Hulk a répondu à l'appel !
                        Iron Man a répondu à l'appel !
                        """);
    }

    @Test
    void prints_nothing_without_arguments() {
        assertThat(outputOf(() -> AvengersCall.main(new String[0]))).isEmpty();
    }

    // Exécute le programme et renvoie tout ce qu'il a affiché avec System.out
    private static String outputOf(Runnable program) {
        var output = new ByteArrayOutputStream();
        var console = System.out;
        System.setOut(new PrintStream(output, true, StandardCharsets.UTF_8));
        try {
            program.run();
        } finally {
            System.setOut(console);
        }
        return output.toString(StandardCharsets.UTF_8);
    }
}
