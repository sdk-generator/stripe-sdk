<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{BankAccount, Card, Source};
use \TypedArray\TypedCollection;

final class GetCustomersCustomerSourcesResponse200Data extends TypedCollection
{
    #[Discriminator('object')]
    protected BankAccount|Card|Source $type;
}
