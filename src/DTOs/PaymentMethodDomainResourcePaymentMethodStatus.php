<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDomainResourcePaymentMethodStatusStatus;

final class PaymentMethodDomainResourcePaymentMethodStatus extends DTO
{
    #[Required]
    public PaymentMethodDomainResourcePaymentMethodStatusStatus $status;

    public PaymentMethodDomainResourcePaymentMethodStatusDetails $status_details;
}
