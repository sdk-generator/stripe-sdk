<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Mode;

final class PostLinkAccountSessionsBodyManualEntry extends DTO
{
    public Mode $mode;
}
