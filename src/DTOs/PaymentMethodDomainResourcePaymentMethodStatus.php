<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\FeedbackOptionStatus;

final class PaymentMethodDomainResourcePaymentMethodStatus extends DTO
{
    #[Required]
    public FeedbackOptionStatus $status;

    public PaymentMethodDomainResourcePaymentMethodStatusDetails $status_details;
}
