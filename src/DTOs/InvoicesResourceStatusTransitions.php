<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicesResourceStatusTransitions extends DTO
{
    public ?int $finalized_at;

    public ?int $marked_uncollectible_at;

    public ?int $paid_at;

    public ?int $voided_at;
}
