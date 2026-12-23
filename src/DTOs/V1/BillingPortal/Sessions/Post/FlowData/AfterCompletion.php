<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\AfterCompletion\{HostedConfirmation, Redirect};
use \StripeSDK\Enums\V1\BillingPortal\Sessions\Post\FlowData\AfterCompletionType;

final class AfterCompletion extends DTO
{
    public HostedConfirmation $hosted_confirmation;

    public Redirect $redirect;

    #[Required]
    public AfterCompletionType $type;
}
