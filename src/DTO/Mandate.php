<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AcssDebitPayments, Type45};

final class Mandate extends DTO
{
    #[Required]
    public CustomerAcceptance $customer_acceptance;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public MandateMultiUse $multi_use;

    #[Wire('object')]
    public const string OBJECT = 'mandate';

    #[Length(max: 5000)]
    public string $on_behalf_of;

    #[Required]
    public string|PaymentMethod $payment_method;

    #[Required]
    public MandatePaymentMethodDetails $payment_method_details;

    public MandateSingleUse $single_use;

    #[Required]
    public AcssDebitPayments $status;

    #[Required]
    public Type45 $type;
}
