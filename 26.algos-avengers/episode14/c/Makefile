CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/repairStack $(BIN_DIR)/repairStack_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/repairStack: main.c repairStack.c repairStack.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c repairStack.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/repairStack_tests: test_repairStack.c repairStack.c repairStack.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_repairStack.c repairStack.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/repairStack
	./$(BIN_DIR)/repairStack

test: $(BIN_DIR)/repairStack_tests
	./$(BIN_DIR)/repairStack_tests

clean:
	rm -f $(BIN_DIR)/repairStack $(BIN_DIR)/repairStack_tests
