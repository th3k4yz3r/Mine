<?php
declare(strict_types=1);

enum SubscriptionStatus: string {

    case Active = "active";
    case PastDue = "due_past";
    case Canceled = "canceled";
    case Trialing = "trialing";

    public function canBeChanged(): bool
    {
        return match ($this) {
            self::Active,
            self::PastDue,
            self::Canceled => false,
            self::Trialing => true,
        };
    }
}

try {
    SubscriptionStatus::from('x-invalide');
    echo "jamais atteint";
} catch (\ValueError $e) {
    echo "error " . $e->getMessage() . "";
} 

$non1 = SubscriptionStatus::tryFrom('x-invalide');
echo $non1;

/* 
3. Enum — 30 min. Backed enum du domaine PayFlow : SubscriptionStatus: string avec Active, PastDue, Canceled, Trialing. Méthode canBeChanged(): bool (implémentée avec match). Puis teste SubscriptionStatus::from('x-invalide') → ValueError, et tryFrom → null. Note la différence.
 */


error "x-invalide" is not a valid backing value for enum SubscriptionStatus%             

on vois bien que le enum ne renvois pas d'erreur mais explique qu'on ne trouve pas la bonne valeur mais le bon type qui n'est pas la meme choses qu'une exepction d'erreur