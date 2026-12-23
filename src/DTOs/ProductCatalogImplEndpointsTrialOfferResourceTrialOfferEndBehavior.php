<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class ProductCatalogImplEndpointsTrialOfferResourceTrialOfferEndBehavior extends DTO
{
    public ProductCatalogImplEndpointsTrialOfferResourceTransition $transition;

    #[Wire('type')]
    public const string TYPE = 'transition';
}
