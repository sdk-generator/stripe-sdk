<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit\MandateOptions;

use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsDefaultFor;
use \TypedArray\TypedMap;

final class DefaultFor extends TypedMap
{
    protected CheckoutAcssDebitMandateOptionsDefaultFor $type;
}
