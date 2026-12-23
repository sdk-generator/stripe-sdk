<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTreasuryOutboundTransfersBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 5000)]
    public string $destination_payment_method;

    public PostTreasuryOutboundTransfersBodyDestinationPaymentMethodData $destination_payment_method_data;

    public PostTreasuryOutboundTransfersBodyDestinationPaymentMethodOptions $destination_payment_method_options;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $statement_descriptor;
}
