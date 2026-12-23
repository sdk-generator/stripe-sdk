<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\InvoiceSettings;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
