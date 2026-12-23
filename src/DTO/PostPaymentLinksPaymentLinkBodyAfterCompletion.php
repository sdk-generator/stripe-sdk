<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type51;

final class PostPaymentLinksPaymentLinkBodyAfterCompletion extends DTO
{
    public PostPaymentLinksPaymentLinkBodyAfterCompletionHostedConfirmation $hosted_confirmation;

    public PostPaymentLinksPaymentLinkBodyAfterCompletionRedirect $redirect;

    #[Required]
    public Type51 $type;
}
