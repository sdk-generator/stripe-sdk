<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Invoice;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\LineItemArray;

final class Lines extends DTO
{
    #[Required]
    public LineItemArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
