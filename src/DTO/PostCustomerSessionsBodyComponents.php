<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCustomerSessionsBodyComponents extends DTO
{
    public PostCustomerSessionsBodyComponentsActiveEntitlements $active_entitlements;

    public PostCustomerSessionsBodyComponentsBuyButton $buy_button;

    public PostCustomerSessionsBodyComponentsCustomerPortal $customer_portal;

    public PostCustomerSessionsBodyComponentsCustomerSheet $customer_sheet;

    public PostCustomerSessionsBodyComponentsMobilePaymentElement $mobile_payment_element;

    public PostCustomerSessionsBodyComponentsPaymentElement $payment_element;

    public PostCustomerSessionsBodyComponentsPricingTable $pricing_table;
}
