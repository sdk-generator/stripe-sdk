<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class QuotesResourceStatusTransitions extends DTO
{
    public ?int $accepted_at;

    public ?int $canceled_at;

    public ?int $finalized_at;
}
