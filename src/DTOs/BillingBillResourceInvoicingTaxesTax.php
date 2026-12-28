<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    BillingBillResourceInvoicingTaxesTaxTaxBehavior, BillingBillResourceInvoicingTaxesTaxTaxabilityReason
};

final class BillingBillResourceInvoicingTaxesTax extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public BillingBillResourceInvoicingTaxesTaxTaxBehavior $tax_behavior;

    public ?BillingBillResourceInvoicingTaxesTaxRateDetails $tax_rate_details;

    #[Required]
    public BillingBillResourceInvoicingTaxesTaxTaxabilityReason $taxability_reason;

    public ?int $taxable_amount;

    #[Wire('type')]
    public const string TYPE = 'tax_rate_details';
}
