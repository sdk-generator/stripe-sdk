<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TransferData extends DTO
{
    public float $amount_percent;

    #[Required]
    public string $destination;
}
