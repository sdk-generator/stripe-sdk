<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\EndBehavior\Transition;

final class EndBehavior extends DTO
{
    #[Required]
    public Transition $transition;
}
