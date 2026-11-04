CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/avengersScanner $(BIN_DIR)/avengersScanner_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/avengersScanner: main.c avengersScanner.c avengersScanner.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c avengersScanner.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/avengersScanner_tests: test_avengersScanner.c avengersScanner.c avengersScanner.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_avengersScanner.c avengersScanner.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/avengersScanner
	./$(BIN_DIR)/avengersScanner

test: $(BIN_DIR)/avengersScanner_tests
	./$(BIN_DIR)/avengersScanner_tests

clean:
	rm -f $(BIN_DIR)/avengersScanner $(BIN_DIR)/avengersScanner_tests
