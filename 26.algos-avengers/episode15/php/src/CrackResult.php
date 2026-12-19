<?php

namespace Avengers;

// password : "" si rien n'a été trouvé dans les bornes fixées
// attempts : nombre de candidats qui ont respecté la règle et dont on a calculé le hash
final readonly class CrackResult
{
    public function __construct(
        public string $password,
        public int $attempts,
    ) {
    }
}
