<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordKlarna extends DTO
{
    #[Length(max: 5000)]
    public string $location;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodKlarnaDetailsResourcePayerDetails $payer_details;

    #[Length(max: 5000), NullableField]
    public ?string $payment_method_category;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    #[Length(max: 5000)]
    public string $reader;
}
