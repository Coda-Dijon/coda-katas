package avengers;

import org.junit.jupiter.api.Test;

import java.io.ByteArrayOutputStream;
import java.io.PrintStream;
import java.nio.charset.StandardCharsets;

import static org.assertj.core.api.Assertions.assertThat;

class AvengersAssembleTest {
    @Test
    void prints_avengers_assemble() {
        assertThat(outputOf(() -> AvengersAssemble.main(new String[0])))
                .isEqualToNormalizingNewlines("Avengers, assemble !\n");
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
