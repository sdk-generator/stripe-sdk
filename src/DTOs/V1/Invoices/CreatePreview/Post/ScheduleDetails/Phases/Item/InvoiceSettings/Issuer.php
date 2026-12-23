<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\InvoiceSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\InvoiceSettings\IssuerType;

final class Issuer extends DTO
{
    public string $account;

    #[Required]
    public IssuerType $type;
}
