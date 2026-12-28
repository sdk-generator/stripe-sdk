<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById\Post\Owner;
use \StripeSDK\Enums\InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    #[Length(max: 5000)]
    public string $address_city;

    #[Length(max: 5000)]
    public string $address_country;

    #[Length(max: 5000)]
    public string $address_line1;

    #[Length(max: 5000)]
    public string $address_line2;

    #[Length(max: 5000)]
    public string $address_state;

    #[Length(max: 5000)]
    public string $address_zip;

    #[Length(max: 5000)]
    public string $exp_month;

    #[Length(max: 5000)]
    public string $exp_year;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $name;

    public Owner $owner;
}
