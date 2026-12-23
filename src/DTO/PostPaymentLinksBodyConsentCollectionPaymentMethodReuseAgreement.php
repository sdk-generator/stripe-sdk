<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Position;

final class PostPaymentLinksBodyConsentCollectionPaymentMethodReuseAgreement extends DTO
{
    #[Required]
    public Position $position;
}
