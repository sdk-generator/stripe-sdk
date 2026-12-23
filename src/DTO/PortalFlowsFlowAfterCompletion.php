<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type58;

final class PortalFlowsFlowAfterCompletion extends DTO
{
    public ?PortalFlowsAfterCompletionHostedConfirmation $hosted_confirmation;

    public ?PortalFlowsAfterCompletionRedirect $redirect;

    #[Required]
    public Type58 $type;
}
