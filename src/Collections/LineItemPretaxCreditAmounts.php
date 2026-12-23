<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoicesResourcePretaxCreditAmount;
use \TypedArray\TypedCollection;

final class LineItemPretaxCreditAmounts extends TypedCollection
{
    protected InvoicesResourcePretaxCreditAmount $type;
}
