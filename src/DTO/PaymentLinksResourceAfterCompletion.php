<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type49;

final class PaymentLinksResourceAfterCompletion extends DTO
{
    public PaymentLinksResourceCompletionBehaviorConfirmationPage $hosted_confirmation;

    public PaymentLinksResourceCompletionBehaviorRedirect $redirect;

    #[Required]
    public Type49 $type;
}
