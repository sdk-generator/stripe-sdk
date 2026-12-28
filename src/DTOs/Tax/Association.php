<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductResourceTaxAssociationTransactionAttemptsArray;

final class Association extends DTO
{
    #[Required, Length(max: 5000)]
    public string $calculation;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'tax.association';

    #[Required, Length(max: 5000)]
    public string $payment_intent;

    public ?TaxProductResourceTaxAssociationTransactionAttemptsArray $tax_transaction_attempts;
}
