<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostChargesBodyTransferData extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 5000)]
    public string $destination;
}
