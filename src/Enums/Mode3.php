<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Mode3: string
{
    case Disabled = 'disabled';
    case NormalizationOnly = 'normalization_only';
    case ValidationAndNormalization = 'validation_and_normalization';
}
