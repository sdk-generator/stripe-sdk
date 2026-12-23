<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SourceFlowType;

final class GetTreasuryReceivedCreditsQueryLinkedFlows extends DTO
{
    #[Required]
    public SourceFlowType $source_flow_type;
}
