<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The AmazonPay dispute type, chargeback or claim
 *
 * Used by:
 * - dispute_payment_method_details_amazon_pay.Dispute_type
 */
enum DisputeTypeEnum: string
{
    case Chargeback = 'chargeback';
    case Claim = 'claim';
}
