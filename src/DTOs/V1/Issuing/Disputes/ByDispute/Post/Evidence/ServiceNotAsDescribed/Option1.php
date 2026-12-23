<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\ServiceNotAsDescribed;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public int|string $canceled_at;

    public string $cancellation_reason;

    public string $explanation;

    public int|string $received_at;
}
