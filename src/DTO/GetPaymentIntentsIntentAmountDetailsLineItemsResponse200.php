<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetPaymentIntentsIntentAmountDetailsLineItemsResponse200Data;

final class GetPaymentIntentsIntentAmountDetailsLineItemsResponse200 extends DTO
{
    #[Required]
    public GetPaymentIntentsIntentAmountDetailsLineItemsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
