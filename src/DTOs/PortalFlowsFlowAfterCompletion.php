<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PortalFlowsFlowAfterCompletionType;

final class PortalFlowsFlowAfterCompletion extends DTO
{
    public ?PortalFlowsAfterCompletionHostedConfirmation $hosted_confirmation;

    public ?PortalFlowsAfterCompletionRedirect $redirect;

    #[Required]
    public PortalFlowsFlowAfterCompletionType $type;
}
