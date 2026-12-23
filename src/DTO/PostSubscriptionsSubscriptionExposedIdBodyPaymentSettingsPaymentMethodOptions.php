<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptions extends DTO
{
    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBillieOption1 $billie;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBlikOption1 $blik;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCardOption1 $card;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|stdClass $konbini;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsPixOption1 $pix;

    public string|stdClass $sepa_debit;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUpiOption1 $upi;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
