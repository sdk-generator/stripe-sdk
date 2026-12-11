<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_radar.value_list_item.Object
 * - radar.value_list_item.Object
 */
enum ListItemEnum: string
{
    case RadarvalueListItem = 'radar.value_list_item';
}
