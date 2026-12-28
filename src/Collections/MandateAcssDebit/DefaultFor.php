<?php
declare(strict_types=1);

namespace StripeSDK\Collections\MandateAcssDebit;

use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsDefaultFor;
use \TypedArray\TypedCollection;

final class DefaultFor extends TypedCollection
{
    protected CheckoutAcssDebitMandateOptionsDefaultFor $type;
}
