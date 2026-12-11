<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the CreditReversal
 *
 * Used by:
 * - treasury.credit_reversal.Status
 * - V1.Treasury.CreditReversals.Get.Query.Status
 */
enum CreditReversalEnum: string
{
    case Canceled = 'canceled';
    case Posted = 'posted';
    case Processing = 'processing';
}
