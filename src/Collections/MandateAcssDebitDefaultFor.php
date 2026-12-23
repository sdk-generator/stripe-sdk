<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsDefaultForItem;
use \TypedArray\TypedCollection;

final class MandateAcssDebitDefaultFor extends TypedCollection
{
    protected CheckoutAcssDebitMandateOptionsDefaultForItem $type;
}
