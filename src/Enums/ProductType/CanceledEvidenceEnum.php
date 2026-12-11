<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ProductType;

/**
 * Whether the product was a merchandise or service.
 *
 * Used by:
 * - issuing_dispute_canceled_evidence.Product_type
 * - issuing_dispute_not_received_evidence.Product_type
 * - issuing_dispute_other_evidence.Product_type
 */
enum CanceledEvidenceEnum: string
{
    case Merchandise = 'merchandise';
    case Service = 'service';
}
