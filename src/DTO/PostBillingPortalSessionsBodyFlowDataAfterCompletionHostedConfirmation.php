<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostBillingPortalSessionsBodyFlowDataAfterCompletionHostedConfirmation extends DTO
{
    #[Length(max: 500)]
    public string $custom_message;
}
