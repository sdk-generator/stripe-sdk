<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaSubscriptions extends TypedCollection
{
    protected Item $type;
}
