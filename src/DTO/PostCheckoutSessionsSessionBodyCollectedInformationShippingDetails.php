<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsSessionBodyCollectedInformationShippingDetails extends DTO
{
    #[Required]
    public PostCheckoutSessionsSessionBodyCollectedInformationShippingDetailsAddress $address;

    #[Required, Length(max: 255)]
    public string $name;
}
