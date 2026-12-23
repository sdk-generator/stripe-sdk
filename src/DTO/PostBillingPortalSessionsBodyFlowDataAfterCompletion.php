<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type58;

final class PostBillingPortalSessionsBodyFlowDataAfterCompletion extends DTO
{
    public PostBillingPortalSessionsBodyFlowDataAfterCompletionHostedConfirmation $hosted_confirmation;

    public PostBillingPortalSessionsBodyFlowDataAfterCompletionRedirect $redirect;

    #[Required]
    public Type58 $type;
}
