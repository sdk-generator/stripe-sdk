<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingTransactionNetworkData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $authorization_code;

    #[Length(max: 5000), NullableField]
    public ?string $processing_date;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
