<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\ReceivedCredits\Get\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SourceFlowType;

final class LinkedFlows extends DTO
{
    #[Required]
    public SourceFlowType $source_flow_type;
}
