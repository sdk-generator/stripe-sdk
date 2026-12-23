<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceTransferData extends DTO
{
    public ?int $amount;

    #[Required]
    public string|Account $destination;
}
