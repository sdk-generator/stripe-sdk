<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupAttemptPaymentMethodDetailsIdealBank, SetupAttemptPaymentMethodDetailsIdealBic};

final class SetupAttemptPaymentMethodDetailsIdeal extends DTO
{
    public ?SetupAttemptPaymentMethodDetailsIdealBank $bank;

    public ?SetupAttemptPaymentMethodDetailsIdealBic $bic;

    public string|PaymentMethod|null $generated_sepa_debit;

    public string|Mandate|null $generated_sepa_debit_mandate;

    #[Length(max: 5000), NullableField]
    public ?string $iban_last4;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}
