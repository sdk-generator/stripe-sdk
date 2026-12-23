<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 5000)]
    public string $destination;
}
