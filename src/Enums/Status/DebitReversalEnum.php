<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the DebitReversal
 *
 * Used by:
 * - treasury.debit_reversal.Status
 */
enum DebitReversalEnum: string
{
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
