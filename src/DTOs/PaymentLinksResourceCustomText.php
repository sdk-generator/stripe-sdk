<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceCustomText extends DTO
{
    public ?PaymentLinksResourceCustomTextPosition $after_submit;

    public ?PaymentLinksResourceCustomTextPosition $shipping_address;

    public ?PaymentLinksResourceCustomTextPosition $submit;

    public ?PaymentLinksResourceCustomTextPosition $terms_of_service_acceptance;
}
