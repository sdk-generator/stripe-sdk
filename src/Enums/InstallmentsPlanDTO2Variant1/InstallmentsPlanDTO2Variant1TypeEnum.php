<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InstallmentsPlanDTO2Variant1;

enum InstallmentsPlanDTO2Variant1TypeEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
