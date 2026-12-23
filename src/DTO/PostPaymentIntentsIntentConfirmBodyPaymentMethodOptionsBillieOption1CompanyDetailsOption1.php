<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RegistrationType2;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBillieOption1CompanyDetailsOption1 extends DTO
{
    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBillieOption1CompanyDetailsOption1Registe1327401f9a320f8c $registered_address;

    #[Length(max: 5000)]
    public string $registered_name;

    #[Length(max: 5000)]
    public string $registration_number;

    public RegistrationType2 $registration_type;

    #[Length(max: 5000)]
    public string $vat;
}
