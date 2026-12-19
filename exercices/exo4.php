<?php
declare(strict_types=1);

function reasonPhraseSwitch(int $code): string
{
    switch ($code) {

        case 200:
            return "OK";
        case 404:
            return "NotFound";
        case 201:
            return "Created";
        case 422:
            return "Unprocessable";
        default:
            echo "";
            break;
    }
    return 'yes';
}


function reasonPhraseMatch(int $code): string
{
    return
        match ($code) {
            200 => "OK",
            404 => "NotFound",
            201 => "Created",
            422 => "Unprocessable",
        };
}


try {
    reasonPhraseMatch(412);
} catch (\UnhandledMatchError $uE) {
    echo $uE->getMessage();
}

/* 
Match — 20 min. Écris d'abord une fonction reasonPhrase(int $code): string avec un switch classique (200 → OK, 404 → Not Found, 422 → Unprocessable, etc.). Puis réécris-la avec match. Teste un code non prévu → UnhandledMatchError. Enfin un match (true) pour des conditions.
 */
