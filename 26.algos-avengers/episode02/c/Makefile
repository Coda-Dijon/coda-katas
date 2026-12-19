CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/tesseractEnergy $(BIN_DIR)/tesseractEnergy_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/tesseractEnergy: main.c tesseractEnergy.c tesseractEnergy.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c tesseractEnergy.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/tesseractEnergy_tests: test_tesseractEnergy.c tesseractEnergy.c tesseractEnergy.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_tesseractEnergy.c tesseractEnergy.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/tesseractEnergy
	./$(BIN_DIR)/tesseractEnergy

test: $(BIN_DIR)/tesseractEnergy_tests
	./$(BIN_DIR)/tesseractEnergy_tests

clean:
	rm -f $(BIN_DIR)/tesseractEnergy $(BIN_DIR)/tesseractEnergy_tests
