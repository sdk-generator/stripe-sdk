<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\{
    DestinationPaymentMethodData, DestinationPaymentMethodOptions, EndUserDetails
};

final class Post extends DTO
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

    public DestinationPaymentMethodData $destination_payment_method_data;

    public DestinationPaymentMethodOptions $destination_payment_method_options;

    public EndUserDetails $end_user_details;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $statement_descriptor;
}
