package avengers;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class RepairStackTest {
    @Test
    void pops_in_reverse_push_order() {
        RepairStack stack = new RepairStack();

        stack.push("Mark III");
        stack.push("Mark IV");
        stack.push("Mark V");

        assertThat(stack.pop()).isEqualTo("Mark V");
        assertThat(stack.pop()).isEqualTo("Mark IV");
        assertThat(stack.pop()).isEqualTo("Mark III");
    }

    @Test
    void pop_on_empty_stack_returns_null() {
        RepairStack stack = new RepairStack();

        assertThat(stack.pop()).isNull();
    }

    @Test
    void pop_after_emptying_returns_null() {
        RepairStack stack = new RepairStack();

        stack.push("Mark III");
        stack.pop();

        assertThat(stack.pop()).isNull();
    }
}
