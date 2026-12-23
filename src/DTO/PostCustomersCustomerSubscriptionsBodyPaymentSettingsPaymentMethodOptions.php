<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptions extends DTO
{
    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBillieOption1 $billie;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBlikOption1 $blik;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCardOption1 $card;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|stdClass $konbini;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPixOption1 $pix;

    public string|stdClass $sepa_debit;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUpiOption1 $upi;

    public string|PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
