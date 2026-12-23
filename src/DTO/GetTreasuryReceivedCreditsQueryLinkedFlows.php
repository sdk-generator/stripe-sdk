<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type92;

final class GetTreasuryReceivedCreditsQueryLinkedFlows extends DTO
{
    #[Required]
    public Type92 $source_flow_type;
}
