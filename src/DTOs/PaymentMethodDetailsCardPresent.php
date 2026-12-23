<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\PaymentMethodDetailsCardPresentReadMethod;

final class PaymentMethodDetailsCardPresent extends DTO
{
    public ?int $amount_authorized;

    #[Length(max: 5000), NullableField]
    public ?string $brand;

    #[Length(max: 5000), NullableField]
    public ?string $brand_product;

    public int $capture_before;

    #[Length(max: 5000), NullableField]
    public ?string $cardholder_name;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $emv_auth_data;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    #[Length(max: 5000), NullableField]
    public ?string $generated_card;

    #[Required]
    public bool $incremental_authorization_supported;

    #[Length(max: 5000), NullableField]
    public ?string $issuer;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000)]
    public string $location;

    #[Length(max: 5000), NullableField]
    public ?string $network;

    #[Length(max: 5000), NullableField]
    public ?string $network_transaction_id;

    public ?PaymentMethodDetailsCardPresentOffline $offline;

    #[Required]
    public bool $overcapture_supported;

    public ?Strings $preferred_locales;

    public ?PaymentMethodDetailsCardPresentReadMethod $read_method;

    #[Length(max: 5000)]
    public string $reader;

    public ?PaymentMethodDetailsCardPresentReceipt $receipt;

    public PaymentFlowsPrivatePaymentMethodsCardPresentCommonWallet $wallet;
}
