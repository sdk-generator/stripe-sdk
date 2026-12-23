<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status7;

final class PaymentMethodDomainResourcePaymentMethodStatus extends DTO
{
    #[Required]
    public Status7 $status;

    public PaymentMethodDomainResourcePaymentMethodStatusDetails $status_details;
}
