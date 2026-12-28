<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Accounts\ByAccount\ExternalAccounts\Get\Response200;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card};
use \TypedArray\TypedCollection;

final class Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card $type;
}
