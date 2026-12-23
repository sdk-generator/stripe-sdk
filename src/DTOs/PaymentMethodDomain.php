<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDomain extends DTO
{
    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $amazon_pay;

    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $apple_pay;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $domain_name;

    #[Required]
    public bool $enabled;

    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $google_pay;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $klarna;

    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $link;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'payment_method_domain';

    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatus $paypal;
}
