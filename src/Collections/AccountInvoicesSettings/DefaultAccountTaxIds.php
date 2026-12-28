<?php
declare(strict_types=1);

namespace StripeSDK\Collections\AccountInvoicesSettings;

use \StripeSDK\DTOs\TaxId;
use \TypedArray\TypedCollection;

final class DefaultAccountTaxIds extends TypedCollection
{
    protected string|TaxId $type;
}
