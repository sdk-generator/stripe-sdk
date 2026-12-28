<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\Dropdown;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\Dropdown\Options\Item;
use \TypedArray\TypedCollection;

final class Options extends TypedCollection
{
    protected Item $type;
}
