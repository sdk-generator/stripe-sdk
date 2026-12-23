<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxAssociationTaxTransactionAttempts;

final class TaxAssociation extends DTO
{
    #[Required, Length(max: 5000)]
    public string $calculation;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'tax.association';

    #[Required, Length(max: 5000)]
    public string $payment_intent;

    public ?TaxAssociationTaxTransactionAttempts $tax_transaction_attempts;
}
