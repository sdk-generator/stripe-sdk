<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit\MandateOptionsDefaultFor;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor extends TypedMap
{
    protected MandateOptionsDefaultFor $type;
}
