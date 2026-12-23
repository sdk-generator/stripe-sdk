<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\AfterCompletion\{HostedConfirmation, Redirect};
use \StripeSDK\Enums\V1\PaymentLinks\Post\AfterCompletionType;

final class AfterCompletion extends DTO
{
    public HostedConfirmation $hosted_confirmation;

    public Redirect $redirect;

    #[Required]
    public AfterCompletionType $type;
}
