<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTokensBody extends DTO
{
    public PostTokensBodyAccount $account;

    public PostTokensBodyBankAccount $bank_account;

    public string|PostTokensBodyCardOption1 $card;

    #[Length(max: 5000)]
    public string $customer;

    public PostTokensBodyCvcUpdate $cvc_update;

    public StringMap $expand;

    public PostTokensBodyPerson $person;

    public PostTokensBodyPii $pii;
}
