CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/strongestAvenger $(BIN_DIR)/strongestAvenger_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/strongestAvenger: main.c strongestAvenger.c strongestAvenger.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c strongestAvenger.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/strongestAvenger_tests: test_strongestAvenger.c strongestAvenger.c strongestAvenger.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_strongestAvenger.c strongestAvenger.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/strongestAvenger
	./$(BIN_DIR)/strongestAvenger

test: $(BIN_DIR)/strongestAvenger_tests
	./$(BIN_DIR)/strongestAvenger_tests

clean:
	rm -f $(BIN_DIR)/strongestAvenger $(BIN_DIR)/strongestAvenger_tests
