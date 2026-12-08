<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InstallmentsPlanDTOVariant1;

enum InstallmentsPlanDTOVariant1TypeEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
