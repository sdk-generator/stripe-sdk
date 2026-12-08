<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InstallmentsPlanDTO5Variant1;

enum InstallmentsPlanDTO5Variant1TypeEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
