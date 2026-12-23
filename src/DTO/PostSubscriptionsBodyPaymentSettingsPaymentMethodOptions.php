<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptions extends DTO
{
    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBillieOption1 $billie;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsBlikOption1 $blik;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCardOption1 $card;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|stdClass $konbini;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPixOption1 $pix;

    public string|stdClass $sepa_debit;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUpiOption1 $upi;

    public string|PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
