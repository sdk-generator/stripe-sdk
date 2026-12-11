<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Customizes the types of values to include when calculating the invoice. Defaults to `next` if unspecified.
 *
 * Used by:
 * - V1.Invoices.CreatePreview.Post.Preview_mode
 */
enum PreviewModeEnum: string
{
    case Next = 'next';
    case Recurring = 'recurring';
}
