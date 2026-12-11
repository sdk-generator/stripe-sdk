<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Surfaces if automatic tax computation is possible given the current customer location information.
 *
 * Used by:
 * - customer_tax.Automatic_tax
 */
enum AutomaticTaxEnum: string
{
    case Failed = 'failed';
    case NotCollecting = 'not_collecting';
    case Supported = 'supported';
    case UnrecognizedLocation = 'unrecognized_location';
}
