<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the most recent automated tax calculation for this invoice.
 *
 * Used by:
 * - automatic_tax.Status
 * - payment_pages_checkout_session_automatic_tax.Status
 * - quotes_resource_automatic_tax.Status
 */
enum AutomaticTaxEnum: string
{
    case Complete = 'complete';
    case Failed = 'failed';
    case RequiresLocationInputs = 'requires_location_inputs';
}
