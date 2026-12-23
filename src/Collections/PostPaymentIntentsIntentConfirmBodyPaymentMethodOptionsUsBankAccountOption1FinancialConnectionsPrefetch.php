<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem $type;
}
