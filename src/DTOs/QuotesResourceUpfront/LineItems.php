<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\QuotesResourceUpfront;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\QuotesResourceUpfrontLineItemsData;

final class LineItems extends DTO
{
    #[Required]
    public QuotesResourceUpfrontLineItemsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
