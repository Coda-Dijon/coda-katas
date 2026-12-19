CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/avengersUniqueness $(BIN_DIR)/avengersUniqueness_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/avengersUniqueness: main.c avengersUniqueness.c avengersUniqueness.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c avengersUniqueness.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/avengersUniqueness_tests: test_avengersUniqueness.c avengersUniqueness.c avengersUniqueness.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_avengersUniqueness.c avengersUniqueness.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/avengersUniqueness
	./$(BIN_DIR)/avengersUniqueness

test: $(BIN_DIR)/avengersUniqueness_tests
	./$(BIN_DIR)/avengersUniqueness_tests

clean:
	rm -f $(BIN_DIR)/avengersUniqueness $(BIN_DIR)/avengersUniqueness_tests
