<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionCustomText extends DTO
{
    public ?PaymentPagesCheckoutSessionCustomTextPosition $after_submit;

    public ?PaymentPagesCheckoutSessionCustomTextPosition $shipping_address;

    public ?PaymentPagesCheckoutSessionCustomTextPosition $submit;

    public ?PaymentPagesCheckoutSessionCustomTextPosition $terms_of_service_acceptance;
}
