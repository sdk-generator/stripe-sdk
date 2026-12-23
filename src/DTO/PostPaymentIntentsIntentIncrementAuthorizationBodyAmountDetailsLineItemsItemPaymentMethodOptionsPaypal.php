<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Category3;

final class PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsLineItemsItemPaymentMethodOptionsPaypal extends DTO
{
    public Category3 $category;

    #[Length(max: 127)]
    public string $description;

    #[Length(max: 127)]
    public string $sold_by;
}
