<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\InvoicesResourcePretaxCreditAmount;
use \TypedArray\TypedCollection;

final class InvoiceTotalPretaxCreditAmounts extends TypedCollection
{
    protected InvoicesResourcePretaxCreditAmount $type;
}
