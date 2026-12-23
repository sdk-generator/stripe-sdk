<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SkipNonRequiredInputs: string
{
    case All = 'all';
    case None = 'none';
}
