<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionNameCollection extends DTO
{
    public PaymentPagesCheckoutSessionBusinessName $business;

    public PaymentPagesCheckoutSessionIndividualName $individual;
}
