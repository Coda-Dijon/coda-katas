CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/invertedMessage $(BIN_DIR)/invertedMessage_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/invertedMessage: main.c invertedMessage.c invertedMessage.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c invertedMessage.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/invertedMessage_tests: test_invertedMessage.c invertedMessage.c invertedMessage.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_invertedMessage.c invertedMessage.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/invertedMessage
	./$(BIN_DIR)/invertedMessage

test: $(BIN_DIR)/invertedMessage_tests
	./$(BIN_DIR)/invertedMessage_tests

clean:
	rm -f $(BIN_DIR)/invertedMessage $(BIN_DIR)/invertedMessage_tests
