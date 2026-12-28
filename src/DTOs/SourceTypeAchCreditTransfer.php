<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeAchCreditTransfer extends DTO
{
    public ?string $account_number;

    public ?string $bank_name;

    public ?string $fingerprint;

    public ?string $refund_account_holder_name;

    public ?string $refund_account_holder_type;

    public ?string $refund_routing_number;

    public ?string $routing_number;

    public ?string $swift_code;
}
