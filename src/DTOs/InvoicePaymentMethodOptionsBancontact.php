<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsBancontactPreferredLanguage;

final class InvoicePaymentMethodOptionsBancontact extends DTO
{
    #[Required]
    public InvoicePaymentMethodOptionsBancontactPreferredLanguage $preferred_language;
}
