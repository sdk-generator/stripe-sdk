<?php

declare(strict_types=1);

namespace StripeSDK\Enums\OptionsCardDTOVariant1\MandateOptions;

enum AmountTypeEnum: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
