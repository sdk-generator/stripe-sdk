<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\Duration\Relative;

final class Duration extends DTO
{
    public Relative $relative;

    #[Wire('type')]
    public const string TYPE = 'relative';
}
