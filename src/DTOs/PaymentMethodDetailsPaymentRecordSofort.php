<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsPaymentRecordSofortPreferredLanguage;

final class PaymentMethodDetailsPaymentRecordSofort extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bank_code;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Length(max: 5000), NullableField]
    public ?string $bic;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public string|PaymentMethod|null $generated_sepa_debit;

    public string|Mandate|null $generated_sepa_debit_mandate;

    #[Length(max: 5000), NullableField]
    public ?string $iban_last4;

    public ?PaymentMethodDetailsPaymentRecordSofortPreferredLanguage $preferred_language;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}
