<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsDefaultForItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor extends TypedMap
{
    protected CheckoutAcssDebitMandateOptionsDefaultForItem $type;
}
