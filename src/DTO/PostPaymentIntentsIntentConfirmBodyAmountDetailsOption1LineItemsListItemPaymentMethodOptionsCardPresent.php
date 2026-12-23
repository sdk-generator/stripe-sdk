<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptionsCardPresent extends DTO
{
    #[Length(max: 12)]
    public string $commodity_code;
}
