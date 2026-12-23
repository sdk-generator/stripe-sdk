<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PreferredLanguage;

final class InvoicePaymentMethodOptionsBancontact extends DTO
{
    #[Required]
    public PreferredLanguage $preferred_language;
}
