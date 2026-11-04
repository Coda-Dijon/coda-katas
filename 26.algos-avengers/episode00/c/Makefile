CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra
BIN_DIR := build/bin

.PHONY: all run clean

all: $(BIN_DIR)/avengersAssemble

$(BIN_DIR):
	mkdir -p $@

$(BIN_DIR)/avengersAssemble: main.c | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c -o $@

run: $(BIN_DIR)/avengersAssemble
	./$(BIN_DIR)/avengersAssemble

clean:
	rm -f $(BIN_DIR)/avengersAssemble
