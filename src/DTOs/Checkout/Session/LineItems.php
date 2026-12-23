<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout\Session;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutSessionLineItemsData;

final class LineItems extends DTO
{
    #[Required]
    public CheckoutSessionLineItemsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
