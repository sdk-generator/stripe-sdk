<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationNetworkData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $acquiring_institution_id;

    #[Length(max: 5000), NullableField]
    public ?string $system_trace_audit_number;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}
