<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TransferData extends DTO
{
    public int $amount;

    #[Required]
    public string $destination;
}
