<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card};
use \TypedArray\TypedCollection;

final class GetAccountsAccountExternalAccountsResponse200Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card $type;
}
