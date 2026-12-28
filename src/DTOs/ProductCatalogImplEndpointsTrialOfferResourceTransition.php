<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductCatalogImplEndpointsTrialOfferResourceTransition extends DTO
{
    #[Discriminator('deleted', ['true' => DeletedPrice::class], whenMissing: Price::class), Required]
    public string|Price|DeletedPrice $price;
}
