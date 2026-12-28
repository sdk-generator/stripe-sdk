<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\Duration;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Relative extends DTO
{
    #[Required]
    public int $iterations;
}
