package avengers;

// password : "" si rien n'a été trouvé dans les bornes fixées
// attempts : nombre de candidats qui ont respecté la règle et dont on a calculé le hash
public record CrackResult(String password, int attempts) {
}
