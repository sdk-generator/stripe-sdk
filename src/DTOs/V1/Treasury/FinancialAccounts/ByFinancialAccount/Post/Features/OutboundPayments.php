<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\OutboundPayments\{
    Ach, UsDomesticWire
};

final class OutboundPayments extends DTO
{
    public Ach $ach;

    public UsDomesticWire $us_domestic_wire;
}
