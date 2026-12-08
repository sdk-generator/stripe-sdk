<?php

declare(strict_types=1);

namespace StripeSDK\Enums\EndConditionsDTOVariant1Item;

enum EndConditionsDTOVariant1ItemTypeEnum: string
{
    case DecreasingItemAmount = 'decreasing_item_amount';
    case ShorteningInterval = 'shortening_interval';
}
