<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetTaxTransactionsTransactionLineItemsResponse200Data;

final class GetTaxTransactionsTransactionLineItemsResponse200 extends DTO
{
    #[Required]
    public GetTaxTransactionsTransactionLineItemsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/tax/transactions/[^/]+/line_items'), Length(max: 5000)]
    public string $url;
}
