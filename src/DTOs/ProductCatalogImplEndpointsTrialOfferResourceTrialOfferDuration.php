<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class ProductCatalogImplEndpointsTrialOfferResourceTrialOfferDuration extends DTO
{
    public ProductCatalogImplEndpointsTrialOfferResourceRelativeDuration $relative;

    #[Wire('type')]
    public const string TYPE = 'relative';
}
