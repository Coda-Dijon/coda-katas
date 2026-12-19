CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/warCry $(BIN_DIR)/warCry_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/warCry: main.c warCry.c warCry.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c warCry.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/warCry_tests: test_warCry.c warCry.c warCry.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_warCry.c warCry.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/warCry
	./$(BIN_DIR)/warCry

test: $(BIN_DIR)/warCry_tests
	./$(BIN_DIR)/warCry_tests

clean:
	rm -f $(BIN_DIR)/warCry $(BIN_DIR)/warCry_tests
