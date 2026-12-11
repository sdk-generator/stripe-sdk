<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the ReceivedCredit. ReceivedCredits are created either `succeeded` (approved) or `failed` (declined). If a ReceivedCredit is declined, the failure reason can be found in the `failure_code` field.
 *
 * Used by:
 * - treasury.received_credit.Status
 * - treasury.received_debit.Status
 * - V1.Treasury.ReceivedCredits.Get.Query.Status
 * - V1.Treasury.ReceivedDebits.Get.Query.Status
 */
enum ReceivedCreditEnum: string
{
    case Failed = 'failed';
    case Succeeded = 'succeeded';
}
