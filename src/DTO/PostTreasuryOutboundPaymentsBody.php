<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTreasuryOutboundPaymentsBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 5000)]
    public string $destination_payment_method;

    public PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodData $destination_payment_method_data;

    public PostTreasuryOutboundPaymentsBodyDestinationPaymentMethodOptions $destination_payment_method_options;

    public PostTreasuryOutboundPaymentsBodyEndUserDetails $end_user_details;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $statement_descriptor;
}
