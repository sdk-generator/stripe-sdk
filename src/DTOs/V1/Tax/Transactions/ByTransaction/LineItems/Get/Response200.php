<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Transactions\ByTransaction\LineItems\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Tax\TransactionLineItemArray;

final class Response200 extends DTO
{
    #[Required]
    public TransactionLineItemArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/tax/transactions/[^/]+/line_items'), Length(max: 5000)]
    public string $url;
}
