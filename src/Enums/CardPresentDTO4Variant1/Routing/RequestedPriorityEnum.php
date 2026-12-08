<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CardPresentDTO4Variant1\Routing;

enum RequestedPriorityEnum: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
