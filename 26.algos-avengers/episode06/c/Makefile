CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/alertThreshold $(BIN_DIR)/alertThreshold_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/alertThreshold: main.c alertThreshold.c alertThreshold.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c alertThreshold.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/alertThreshold_tests: test_alertThreshold.c alertThreshold.c alertThreshold.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_alertThreshold.c alertThreshold.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/alertThreshold
	./$(BIN_DIR)/alertThreshold

test: $(BIN_DIR)/alertThreshold_tests
	./$(BIN_DIR)/alertThreshold_tests

clean:
	rm -f $(BIN_DIR)/alertThreshold $(BIN_DIR)/alertThreshold_tests
