<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Account\ExternalAccounts;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card};
use \TypedArray\TypedCollection;

final class Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card $type;
}
