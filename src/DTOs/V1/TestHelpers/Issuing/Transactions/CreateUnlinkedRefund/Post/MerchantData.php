<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\MerchantDataCategory;

final class MerchantData extends DTO
{
    #[Length(max: 5000)]
    public MerchantDataCategory $category;

    #[Length(max: 5000)]
    public string $city;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $network_id;

    #[Length(max: 5000)]
    public string $postal_code;

    #[Length(max: 5000)]
    public string $state;

    #[Length(max: 5000)]
    public string $terminal_id;

    #[Length(max: 5000)]
    public string $url;
}
