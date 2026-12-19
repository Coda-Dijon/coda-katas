CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/avengersRanking $(BIN_DIR)/avengersRanking_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/avengersRanking: main.c avengersRanking.c avengersRanking.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c avengersRanking.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/avengersRanking_tests: test_avengersRanking.c avengersRanking.c avengersRanking.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_avengersRanking.c avengersRanking.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/avengersRanking
	./$(BIN_DIR)/avengersRanking

test: $(BIN_DIR)/avengersRanking_tests
	./$(BIN_DIR)/avengersRanking_tests

clean:
	rm -f $(BIN_DIR)/avengersRanking $(BIN_DIR)/avengersRanking_tests
