<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card};
use \TypedArray\TypedCollection;

final class AccountExternalAccountsData extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card $type;
}
