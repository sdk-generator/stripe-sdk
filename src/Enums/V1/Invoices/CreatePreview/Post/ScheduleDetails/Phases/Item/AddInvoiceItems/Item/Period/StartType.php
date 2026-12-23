<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\AddInvoiceItems\Item\Period;

enum StartType: string
{
    case MaxItemPeriodStart = 'max_item_period_start';
    case PhaseStart = 'phase_start';
    case Timestamp = 'timestamp';
}
