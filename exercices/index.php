<?php
declare(strict_types=1);

function createCustomer(string $name, ?string $email = null, string $currency = 'EUR', int $retentionDays = 90): array
{
    return [
        "name" => $name,
        "email" => $email,
        "currency" => $currency,
        "rententionDays" => $retentionDays,
    ];
}


/* 
5. Named arguments — 15 min. Fonction createCustomer(string $name, ?string $email = null, string $currency = 'EUR', int $retentionDays = 90). Appelle-la en ne changeant que currency: puis que retentionDays: — sans toucher aux autres. Note quand ça améliore la lisibilité et quand c'est du bruit.
 */
