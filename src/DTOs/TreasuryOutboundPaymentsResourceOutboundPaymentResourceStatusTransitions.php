<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TreasuryOutboundPaymentsResourceOutboundPaymentResourceStatusTransitions extends DTO
{
    public ?int $canceled_at;

    public ?int $failed_at;

    public ?int $posted_at;

    public ?int $returned_at;
}
