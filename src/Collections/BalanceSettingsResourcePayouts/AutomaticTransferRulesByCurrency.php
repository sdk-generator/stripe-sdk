<?php
declare(strict_types=1);

namespace StripeSDK\Collections\BalanceSettingsResourcePayouts;

use \StripeSDK\Collections\BalanceSettingsResourceAutomaticTransferRuleArray;
use \TypedArray\TypedMap;

final class AutomaticTransferRulesByCurrency extends TypedMap
{
    protected BalanceSettingsResourceAutomaticTransferRuleArray $type;
}
