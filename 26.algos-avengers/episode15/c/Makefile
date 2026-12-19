CC      ?= cc
CFLAGS  ?= -std=c11 -Wall -Wextra -I.
LDLIBS  ?= -lm
BIN_DIR := build/bin

.PHONY: all run test clean

all: $(BIN_DIR)/doomMainframe $(BIN_DIR)/doomMainframe_tests

$(BIN_DIR):
	mkdir -p $@

# main program
$(BIN_DIR)/doomMainframe: main.c doomMainframe.c doomMainframe.h doomHash.c doomHash.h | $(BIN_DIR)
	$(CC) $(CFLAGS) main.c doomMainframe.c doomHash.c -o $@ $(LDLIBS)

# unit tests
$(BIN_DIR)/doomMainframe_tests: test_doomMainframe.c doomMainframe.c doomMainframe.h doomHash.c doomHash.h | $(BIN_DIR)
	$(CC) $(CFLAGS) test_doomMainframe.c doomMainframe.c doomHash.c -o $@ $(LDLIBS)

run: $(BIN_DIR)/doomMainframe
	./$(BIN_DIR)/doomMainframe

test: $(BIN_DIR)/doomMainframe_tests
	./$(BIN_DIR)/doomMainframe_tests

clean:
	rm -f $(BIN_DIR)/doomMainframe $(BIN_DIR)/doomMainframe_tests
