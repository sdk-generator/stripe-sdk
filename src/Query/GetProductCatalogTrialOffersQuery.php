<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetProductCatalogTrialOffersQueryCreatedOption1;

final class GetProductCatalogTrialOffersQuery extends QueryParams
{
    public bool $active;

    public int|GetProductCatalogTrialOffersQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public StringMap $prices;

    #[Length(max: 5000)]
    public string $starting_after;
}
