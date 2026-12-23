<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordCashapp extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $buyer_id;

    #[Length(max: 5000), NullableField]
    public ?string $cashtag;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
