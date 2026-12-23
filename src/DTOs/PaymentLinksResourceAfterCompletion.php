<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentLinksResourceAfterCompletionType;

final class PaymentLinksResourceAfterCompletion extends DTO
{
    public PaymentLinksResourceCompletionBehaviorConfirmationPage $hosted_confirmation;

    public PaymentLinksResourceCompletionBehaviorRedirect $redirect;

    #[Required]
    public PaymentLinksResourceAfterCompletionType $type;
}
