<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\ProductCatalog;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    DeletedPrice, Price, ProductCatalogImplEndpointsTrialOfferResourceTrialOfferDuration,
    ProductCatalogImplEndpointsTrialOfferResourceTrialOfferEndBehavior
};

final class TrialOffer extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public ProductCatalogImplEndpointsTrialOfferResourceTrialOfferDuration $duration;

    #[Required]
    public ProductCatalogImplEndpointsTrialOfferResourceTrialOfferEndBehavior $end_behavior;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Length(max: 255), NullableField]
    public ?string $nickname;

    #[Wire('object')]
    public const string OBJECT = 'product_catalog.trial_offer';

    #[Discriminator('deleted', ['true' => DeletedPrice::class], whenMissing: Price::class), Required]
    public string|Price|DeletedPrice $price;
}
