let notes = [12, 14, 16];

function calculerSomme(tableau) {
    let somme = 0;

    for (let i = 0; i < tableau.length; i++) {
        somme += tableau[i];
    }

    return somme;
}

let resultat = calculerSomme(notes);

console.log(resultat);