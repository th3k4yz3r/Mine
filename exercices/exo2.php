<?php
declare(strict_types=1);

final readonly class Money {
    public function __construct(public readonly int $cents)
    {}

    public function add(Money $other): static
    {
        return new static($this->cents + $other->cents);
    }

}

$moneyA = new Money(500);

//$moneyA = 100;

$moneyB = new Money(100);

$moneyC = $moneyA->add($moneyB);

var_dump($moneyC);


/* Objet de valeur Money : final readonly class Money { public function __construct(public readonly int $cents) {} }. Tente de muter $m->cents = 500 après construction → erreur. Implémente add(Money $other): static qui retourne une nouvelle instance. C'est le pattern exact que tu utiliseras dans PayFlow pour les montants en cents 
 */

$moneyA = 100 donne une erreur qui dis qu'on ne peut pas 
le changer car c'est normal la classe et une classe final : qui 
veut dire qu'elle est non heritable, et readonly c'est a dire qu'elle
 est uniquement accessible dans la classe et non pas ailleiur. tous comme 
 la variables $cents. 