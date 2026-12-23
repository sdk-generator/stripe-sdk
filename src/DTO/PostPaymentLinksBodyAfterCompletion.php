<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type51;

final class PostPaymentLinksBodyAfterCompletion extends DTO
{
    public PostPaymentLinksBodyAfterCompletionHostedConfirmation $hosted_confirmation;

    public PostPaymentLinksBodyAfterCompletionRedirect $redirect;

    #[Required]
    public Type51 $type;
}
