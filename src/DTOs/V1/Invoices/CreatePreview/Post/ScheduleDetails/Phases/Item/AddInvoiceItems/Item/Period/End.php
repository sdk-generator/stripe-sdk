<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\AddInvoiceItems\Item\Period;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type69;

final class End extends DTO
{
    public int $timestamp;

    #[Required]
    public Type69 $type;
}
