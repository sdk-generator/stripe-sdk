<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\{
    ActiveEntitlements, BuyButton, CustomerPortal, CustomerSheet, MobilePaymentElement, PaymentElement, PricingTable
};

final class Components extends DTO
{
    public ActiveEntitlements $active_entitlements;

    public BuyButton $buy_button;

    public CustomerPortal $customer_portal;

    public CustomerSheet $customer_sheet;

    public MobilePaymentElement $mobile_payment_element;

    public PaymentElement $payment_element;

    public PricingTable $pricing_table;
}
