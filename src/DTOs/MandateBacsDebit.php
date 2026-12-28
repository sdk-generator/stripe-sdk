<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{MandateBacsDebitNetworkStatus, MandateBacsDebitRevocationReason};

final class MandateBacsDebit extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $display_name;

    #[Required]
    public MandateBacsDebitNetworkStatus $network_status;

    #[Required, Length(max: 5000)]
    public string $reference;

    public ?MandateBacsDebitRevocationReason $revocation_reason;

    #[Length(max: 5000), NullableField]
    public ?string $service_user_number;

    #[Required, Length(max: 5000)]
    public string $url;
}
