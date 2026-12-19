CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/averagePower $(BIN_DIR)/averagePower_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/averagePower: main.c averagePower.c averagePower.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c averagePower.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/averagePower_tests: test_averagePower.c averagePower.c averagePower.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_averagePower.c averagePower.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/averagePower
	./$(BIN_DIR)/averagePower

test: $(BIN_DIR)/averagePower_tests
	./$(BIN_DIR)/averagePower_tests

clean:
	rm -f $(BIN_DIR)/averagePower $(BIN_DIR)/averagePower_tests
