<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsBrand,
    PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsFunding,
    PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsNetwork
};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $authorization_code;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsBrand $brand;

    public int $capture_before;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceChecks $checks;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?int $exp_month;

    public ?int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsFunding $funding;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceInstallments $installments;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsNetwork $network;

    #[Length(max: 5000), NullableField]
    public ?string $network_advice_code;

    #[Length(max: 5000), NullableField]
    public ?string $network_decline_code;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceNetworkToken $network_token;

    #[Length(max: 5000), NullableField]
    public ?string $network_transaction_id;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceThreeDSecure $three_d_secure;

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceWallet $wallet;
}
