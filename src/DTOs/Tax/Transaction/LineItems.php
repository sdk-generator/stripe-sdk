<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax\Transaction;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxTransactionLineItemsData;

final class LineItems extends DTO
{
    #[Required]
    public TaxTransactionLineItemsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/tax/transactions/[^/]+/line_items'), Length(max: 5000)]
    public string $url;
}
