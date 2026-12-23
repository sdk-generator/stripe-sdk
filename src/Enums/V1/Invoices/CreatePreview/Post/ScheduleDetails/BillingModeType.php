<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetails;

enum BillingModeType: string
{
    case Classic = 'classic';
    case Flexible = 'flexible';
}
