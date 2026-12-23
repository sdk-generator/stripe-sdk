<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type51;

final class PaymentLinksResourceAfterCompletion extends DTO
{
    public PaymentLinksResourceCompletionBehaviorConfirmationPage $hosted_confirmation;

    public PaymentLinksResourceCompletionBehaviorRedirect $redirect;

    #[Required]
    public Type51 $type;
}
