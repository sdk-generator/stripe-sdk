<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsKlarna extends DTO
{
    public ?string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;
}
