<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Behavior;

/**
 * Used by:
 * - V1.Invoices.ByInvoice.RemoveLines.Post.LinesItem.Behavior
 */
enum LinesLinesEnum: string
{
    case Delete = 'delete';
    case Unassign = 'unassign';
}
