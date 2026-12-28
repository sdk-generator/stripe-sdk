<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\Sources\Get\Response200;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card, Source};
use \TypedArray\TypedCollection;

final class Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card|Source $type;
}
