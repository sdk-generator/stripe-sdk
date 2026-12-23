<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Customer;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CustomerTaxIdsData;

final class TaxIds extends DTO
{
    #[Required]
    public CustomerTaxIdsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
