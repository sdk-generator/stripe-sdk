<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount\Post\{Fleet, Fuel};

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $final_amount;

    public Fleet $fleet;

    public Fuel $fuel;
}
