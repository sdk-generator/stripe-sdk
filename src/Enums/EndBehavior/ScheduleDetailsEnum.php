<?php

declare(strict_types=1);

namespace StripeSDK\Enums\EndBehavior;

/**
 * Used by:
 * - V1.Invoices.CreatePreview.Post.Schedule_details.End_behavior
 */
enum ScheduleDetailsEnum: string
{
    case Cancel = 'cancel';
    case Release = 'release';
}
