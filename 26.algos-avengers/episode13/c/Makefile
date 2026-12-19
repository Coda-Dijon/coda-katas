CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/lokiCode $(BIN_DIR)/lokiCode_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/lokiCode: main.c lokiCode.c lokiCode.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c lokiCode.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/lokiCode_tests: test_lokiCode.c lokiCode.c lokiCode.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_lokiCode.c lokiCode.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/lokiCode
	./$(BIN_DIR)/lokiCode

test: $(BIN_DIR)/lokiCode_tests
	./$(BIN_DIR)/lokiCode_tests

clean:
	rm -f $(BIN_DIR)/lokiCode $(BIN_DIR)/lokiCode_tests
