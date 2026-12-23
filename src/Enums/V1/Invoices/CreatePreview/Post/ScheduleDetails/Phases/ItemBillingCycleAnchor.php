<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases;

enum ItemBillingCycleAnchor: string
{
    case Automatic = 'automatic';
    case PhaseStart = 'phase_start';
}
