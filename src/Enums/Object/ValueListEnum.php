<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_radar.value_list.Object
 * - radar.value_list.Object
 */
enum ValueListEnum: string
{
    case RadarvalueList = 'radar.value_list';
}
