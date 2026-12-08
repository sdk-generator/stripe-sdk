<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CardPresentDTO5Variant1;

enum CaptureMethodEnum: string
{
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
