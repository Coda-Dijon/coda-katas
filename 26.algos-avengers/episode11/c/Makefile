CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/avengersCensus $(BIN_DIR)/avengersCensus_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/avengersCensus: main.c avengersCensus.c avengersCensus.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c avengersCensus.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/avengersCensus_tests: test_avengersCensus.c avengersCensus.c avengersCensus.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_avengersCensus.c avengersCensus.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/avengersCensus
	./$(BIN_DIR)/avengersCensus

test: $(BIN_DIR)/avengersCensus_tests
	./$(BIN_DIR)/avengersCensus_tests

clean:
	rm -f $(BIN_DIR)/avengersCensus $(BIN_DIR)/avengersCensus_tests
