<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\AcssDebit\MandateOptionsDefaultFor;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor extends TypedMap
{
    protected MandateOptionsDefaultFor $type;
}
