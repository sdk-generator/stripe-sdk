<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * Details on why we couldn't commit the tax transaction.
 *
 * Used by:
 * - tax_product_resource_tax_association_transaction_attempts_resource_errored.Reason
 */
enum ResourceErroredEnum: string
{
    case AnotherPaymentAssociatedWithCalculation = 'another_payment_associated_with_calculation';
    case CalculationExpired = 'calculation_expired';
    case CurrencyMismatch = 'currency_mismatch';
    case OriginalTransactionVoided = 'original_transaction_voided';
    case UniqueReferenceViolation = 'unique_reference_violation';
}
