<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Invoiceitem;

use \StripeSDK\DTOs\Discount;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected string|Discount $type;
}
