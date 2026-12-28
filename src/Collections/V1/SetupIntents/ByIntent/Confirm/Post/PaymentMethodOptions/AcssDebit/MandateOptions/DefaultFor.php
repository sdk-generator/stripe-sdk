<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptions;

use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsDefaultFor;
use \TypedArray\TypedMap;

final class DefaultFor extends TypedMap
{
    protected CheckoutAcssDebitMandateOptionsDefaultFor $type;
}
