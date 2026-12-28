<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class InteracPresent extends DTO
{
    #[Length(max: 5000)]
    public string $number;
}
