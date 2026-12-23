<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Tokens\Post\{Account, BankAccount, CvcUpdate, Person, Pii};
use \StripeSDK\DTOs\V1\Tokens\Post\Card\Option1;

final class Post extends DTO
{
    public Account $account;

    public BankAccount $bank_account;

    public string|Option1 $card;

    #[Length(max: 5000)]
    public string $customer;

    public CvcUpdate $cvc_update;

    public StringMap $expand;

    public Person $person;

    public Pii $pii;
}
