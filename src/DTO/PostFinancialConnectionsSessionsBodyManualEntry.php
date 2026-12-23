<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Mode;

final class PostFinancialConnectionsSessionsBodyManualEntry extends DTO
{
    public Mode $mode;
}
