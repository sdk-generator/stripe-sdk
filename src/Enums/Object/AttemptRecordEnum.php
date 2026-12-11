<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - payment_attempt_record.Object
 */
enum AttemptRecordEnum: string
{
    case PaymentAttemptRecord = 'payment_attempt_record';
}
