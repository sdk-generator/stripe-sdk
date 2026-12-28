<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Customer\Sources;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card, Source};
use \TypedArray\TypedCollection;

final class Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card|Source $type;
}
