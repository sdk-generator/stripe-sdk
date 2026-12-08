<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InstallmentsPlanDTO4Variant1;

enum InstallmentsPlanDTO4Variant1TypeEnum: string
{
    case Bonus = 'bonus';
    case FixedCount = 'fixed_count';
    case Revolving = 'revolving';
}
