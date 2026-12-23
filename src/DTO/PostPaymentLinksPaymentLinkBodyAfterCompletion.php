<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type49;

final class PostPaymentLinksPaymentLinkBodyAfterCompletion extends DTO
{
    public PostPaymentLinksPaymentLinkBodyAfterCompletionHostedConfirmation $hosted_confirmation;

    public PostPaymentLinksPaymentLinkBodyAfterCompletionRedirect $redirect;

    #[Required]
    public Type49 $type;
}
