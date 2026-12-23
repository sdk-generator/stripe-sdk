<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{DeletedDiscount, Discount};
use \TypedArray\TypedCollection;

final class InvoiceDiscounts extends TypedCollection
{
    #[Discriminator('deleted', ['true' => DeletedDiscount::class], whenMissing: Discount::class)]
    protected string|Discount|DeletedDiscount $type;
}
