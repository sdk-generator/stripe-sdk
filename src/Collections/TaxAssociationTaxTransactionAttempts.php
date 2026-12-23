<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxProductResourceTaxAssociationTransactionAttempts;
use \TypedArray\TypedCollection;

final class TaxAssociationTaxTransactionAttempts extends TypedCollection
{
    protected TaxProductResourceTaxAssociationTransactionAttempts $type;
}
