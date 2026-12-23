<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

final class Post extends DTO
{
    #[Required]
    public string|int $active_from;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public CountryOptions $country_options;

    public StringMap $expand;

    public int $expires_at;
}
