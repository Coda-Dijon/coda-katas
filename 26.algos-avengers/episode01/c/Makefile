CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra
BIN_DIR := build/bin

.PHONY: all run clean

all: $(BIN_DIR)/avengersCall

$(BIN_DIR):
	mkdir -p $@

$(BIN_DIR)/avengersCall: main.c | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c -o $@

run: $(BIN_DIR)/avengersCall
	./$(BIN_DIR)/avengersCall $(ARGS)

clean:
	rm -f $(BIN_DIR)/avengersCall
