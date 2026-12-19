CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/pymSequence $(BIN_DIR)/pymSequence_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/pymSequence: main.c pymSequence.c pymSequence.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c pymSequence.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/pymSequence_tests: test_pymSequence.c pymSequence.c pymSequence.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_pymSequence.c pymSequence.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/pymSequence
	./$(BIN_DIR)/pymSequence

test: $(BIN_DIR)/pymSequence_tests
	./$(BIN_DIR)/pymSequence_tests

clean:
	rm -f $(BIN_DIR)/pymSequence $(BIN_DIR)/pymSequence_tests
