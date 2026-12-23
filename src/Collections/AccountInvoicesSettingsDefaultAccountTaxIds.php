<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxId;
use \TypedArray\TypedCollection;

final class AccountInvoicesSettingsDefaultAccountTaxIds extends TypedCollection
{
    protected string|TaxId $type;
}
