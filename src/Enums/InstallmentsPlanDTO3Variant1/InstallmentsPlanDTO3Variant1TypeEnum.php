<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InstallmentsPlanDTO3Variant1;

enum InstallmentsPlanDTO3Variant1TypeEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
