<?php
declare(strict_types=1);

function add(int $a, int $b): float {
    return ($a + $b);
}

echo add(1.4, 2);


PHP Fatal error:  Uncaught TypeError: add(): Argument #1 ($a) must be of type int, float given, called in /Users/cheghiles/day1/index.php on line 8 and defined in /Users/cheghiles/day1/index.php:4

le mode strict est un mode ou le typage est strict c'est a dire que si tu ne n'envoie pas le type demander tu vas recevoir une erreur et si tu attends un type particulier et que tu la pas en resultat cela te donnera encore une erreur.
pourquoi cela ce produit car lors de l'initialisation de la fonction, ya une allocation memoire des deux parametre d'entreé avec une signature int par exemple dans notre cas a nous et pareille pour la sortie attendu 



function dd($data, bool $die = true): void
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    
    if ($die) {
        die();
    }
}

/* 1. Typage strict — 20 min. Fichier avec declare(strict_types=1). 
Écris add(int $a, int $b): int, appelle-la avec add(1.7, 2) 
— observe le TypeError, comprends pourquoi. Puis divise(int $a, int $b): float 
— retourne-t-elle un float en mode strict 
? Vérifie, note ce que strict mode contrôle (arguments ET retour).
 */