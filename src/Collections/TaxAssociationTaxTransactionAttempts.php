<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxProductResourceTaxAssociationTransactionAttempts;
use \TypedArray\TypedCollection;

final class TaxAssociationTaxTransactionAttempts extends TypedCollection
{
    protected TaxProductResourceTaxAssociationTransactionAttempts $type;
}
