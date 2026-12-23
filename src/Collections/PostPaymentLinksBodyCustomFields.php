<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyCustomFields extends TypedCollection
{
    protected Item $type;
}
