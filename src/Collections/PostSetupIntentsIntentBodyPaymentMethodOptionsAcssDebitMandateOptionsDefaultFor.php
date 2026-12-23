<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebit\MandateOptionsDefaultFor;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor extends TypedMap
{
    protected MandateOptionsDefaultFor $type;
}
