<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Invoices\Post\PaymentSettings\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostInvoicesBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
