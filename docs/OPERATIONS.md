# Stripe SDK for PHP (generated): operations

[All 612 operations](#operation-index) are available under `StripeSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Both setup intent operations return [`SetupIntent`](../src/DTOs/SetupIntent.php). Import [`Post`](../src/DTOs/V1/SetupIntents/Post.php) for the body of `POST /v1/setup_intents`. For `POST /v1/setup_intents/{intent}` use [`ByIntent\Post`](../src/DTOs/V1/SetupIntents/ByIntent/Post.php).

```php
use \StripeSDK\DTOs\V1\SetupIntents\Post;
```

## Enum imports

Each `usage` field is typed by its parent. Import both under local aliases if you use them in the same file.

```php
use \StripeSDK\Enums\V1\SetupIntents\PostUsage as SetupUsage;
use \StripeSDK\Enums\V1\Sources\PostUsage as SourceUsage;

$setup->usage = SetupUsage::OffSession;
$source->usage = SourceUsage::Reusable;
```

The contract distinguishes a resource's `type` from fields such as `source_type`. Use the DTO property to choose the import.

| Field | Type under `StripeSDK\Enums` |
| --- | --- |
| `Account::$type` | [`Account\Type`](../src/Enums/Account/Type.php) |
| `PaymentMethodUsBankAccount::$account_type` | [`InboundTransfersPaymentMethodDetailsUsBankAccountAccountType`](../src/Enums/InboundTransfersPaymentMethodDetailsUsBankAccountAccountType.php) |
| `Price::$type` | [`Price\Type`](../src/Enums/Price/Type.php) |
| `BillingCreditGrantsResourceScope::$price_type` | [`PriceType`](../src/Enums/PriceType.php) |
| `Source::$type` | [`Source\Type`](../src/Enums/Source/Type.php) |
| `source_type` in payout and transfer requests | [`SourceType`](../src/Enums/SourceType.php) |

Payouts and transfers use the same choice for `source_type`.

```php
use \StripeSDK\Enums\SourceType;

$payout->source_type = SourceType::Card;
$transfer->source_type = SourceType::Card;
```

## Operation example

Set `http_errors: true` on the connector. Use a test key with the `basicAuth` scheme and an empty password. The [offline test](../Tests/PaymentIntentExampleTest.php) shows how to configure `$connector` and inspect the submitted form.

```php
use \StripeSDK\Api\V1\PaymentIntentsApi;
use \StripeSDK\DTOs\PaymentIntent;
use \StripeSDK\DTOs\V1\PaymentIntents\{Post, Post\AutomaticPaymentMethods};
use \StripeSDK\Enums\PaymentFlowsAutomaticPaymentMethodsPaymentIntentAllowRedirects as AllowRedirects;

$body = new Post();
$body->amount = 2000;
$body->currency = 'eur';
$body->automatic_payment_methods = new AutomaticPaymentMethods();
$body->automatic_payment_methods->enabled = true;
$body->automatic_payment_methods->allow_redirects = AllowRedirects::Always;

$intent = PaymentIntentsApi::post($body, connector: $connector);
if ($intent instanceof PaymentIntent) {
    $id = $intent->id;
}
```

The form sends `automatic_payment_methods[enabled]=true` and `automatic_payment_methods[allow_redirects]=always`. For the Pix tax setting, import [`CheckoutPixPaymentMethodOptionsAmountIncludesIof`](../src/Enums/CheckoutPixPaymentMethodOptionsAmountIncludesIof.php). HTTP errors raise `SDKRuntime\ApiException`.

## Operation index

| Operation | HTTP | Path | Method under `StripeSDK\Api` |
| --- | --- | --- | --- |
| Retrieve account | GET | `/v1/account` | [`V1\AccountApi::get()`](../src/Api/V1/AccountApi.php#L14) |
| Create an account link | POST | `/v1/account_links` | [`V1\AccountLinksApi::post()`](../src/Api/V1/AccountLinksApi.php#L14) |
| Create an Account Session | POST | `/v1/account_sessions` | [`V1\AccountSessionsApi::post()`](../src/Api/V1/AccountSessionsApi.php#L14) |
| List all connected accounts | GET | `/v1/accounts` | [`V1\AccountsApi::get()`](../src/Api/V1/AccountsApi.php#L19) |
| Create an account | POST | `/v1/accounts` | [`V1\AccountsApi::post()`](../src/Api/V1/AccountsApi.php#L42) |
| Delete an account | DELETE | `/v1/accounts/{account}` | [`V1\AccountsApi::deleteByAccount()`](../src/Api/V1/AccountsApi.php#L66) |
| Retrieve account | GET | `/v1/accounts/{account}` | [`V1\AccountsApi::getByAccount()`](../src/Api/V1/AccountsApi.php#L89) |
| Update an account | POST | `/v1/accounts/{account}` | [`V1\AccountsApi::postByAccount()`](../src/Api/V1/AccountsApi.php#L114) |
| Create an external account | POST | `/v1/accounts/{account}/bank_accounts` | [`V1\Accounts\ByAccount\BankAccountsApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/BankAccountsApi.php#L19) |
| Delete an external account | DELETE | `/v1/accounts/{account}/bank_accounts/{id}` | [`V1\Accounts\ByAccount\BankAccountsApi::deleteByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/BankAccountsApi.php#L45) |
| Retrieve an external account | GET | `/v1/accounts/{account}/bank_accounts/{id}` | [`V1\Accounts\ByAccount\BankAccountsApi::getByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/BankAccountsApi.php#L68) |
| Update a bank account | POST | `/v1/accounts/{account}/bank_accounts/{id}` | [`V1\Accounts\ByAccount\BankAccountsApi::postByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/BankAccountsApi.php#L93) |
| List all account capabilities | GET | `/v1/accounts/{account}/capabilities` | [`V1\Accounts\ByAccount\CapabilitiesApi::getByAccount()`](../src/Api/V1/Accounts/ByAccount/CapabilitiesApi.php#L19) |
| Retrieve an Account Capability | GET | `/v1/accounts/{account}/capabilities/{capability}` | [`V1\Accounts\ByAccount\CapabilitiesApi::getByAccountAndCapability()`](../src/Api/V1/Accounts/ByAccount/CapabilitiesApi.php#L44) |
| Update an Account Capability | POST | `/v1/accounts/{account}/capabilities/{capability}` | [`V1\Accounts\ByAccount\CapabilitiesApi::postByAccountAndCapability()`](../src/Api/V1/Accounts/ByAccount/CapabilitiesApi.php#L69) |
| List all external accounts | GET | `/v1/accounts/{account}/external_accounts` | [`V1\Accounts\ByAccount\ExternalAccountsApi::getByAccount()`](../src/Api/V1/Accounts/ByAccount/ExternalAccountsApi.php#L21) |
| Create an external account | POST | `/v1/accounts/{account}/external_accounts` | [`V1\Accounts\ByAccount\ExternalAccountsApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/ExternalAccountsApi.php#L46) |
| Delete an external account | DELETE | `/v1/accounts/{account}/external_accounts/{id}` | [`V1\Accounts\ByAccount\ExternalAccountsApi::deleteByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/ExternalAccountsApi.php#L72) |
| Retrieve an external account | GET | `/v1/accounts/{account}/external_accounts/{id}` | [`V1\Accounts\ByAccount\ExternalAccountsApi::getByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/ExternalAccountsApi.php#L95) |
| Update a bank account | POST | `/v1/accounts/{account}/external_accounts/{id}` | [`V1\Accounts\ByAccount\ExternalAccountsApi::postByAccountAndId()`](../src/Api/V1/Accounts/ByAccount/ExternalAccountsApi.php#L120) |
| Create a login link | POST | `/v1/accounts/{account}/login_links` | [`V1\Accounts\ByAccount\LoginLinksApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/LoginLinksApi.php#L15) |
| List all persons | GET | `/v1/accounts/{account}/people` | [`V1\Accounts\ByAccount\PeopleApi::getByAccount()`](../src/Api/V1/Accounts/ByAccount/PeopleApi.php#L20) |
| Create a person | POST | `/v1/accounts/{account}/people` | [`V1\Accounts\ByAccount\PeopleApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/PeopleApi.php#L45) |
| Delete a person | DELETE | `/v1/accounts/{account}/people/{person}` | [`V1\Accounts\ByAccount\PeopleApi::deleteByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PeopleApi.php#L71) |
| Retrieve a person | GET | `/v1/accounts/{account}/people/{person}` | [`V1\Accounts\ByAccount\PeopleApi::getByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PeopleApi.php#L94) |
| Update a person | POST | `/v1/accounts/{account}/people/{person}` | [`V1\Accounts\ByAccount\PeopleApi::postByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PeopleApi.php#L119) |
| List all persons | GET | `/v1/accounts/{account}/persons` | [`V1\Accounts\ByAccount\PersonsApi::getByAccount()`](../src/Api/V1/Accounts/ByAccount/PersonsApi.php#L20) |
| Create a person | POST | `/v1/accounts/{account}/persons` | [`V1\Accounts\ByAccount\PersonsApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/PersonsApi.php#L45) |
| Delete a person | DELETE | `/v1/accounts/{account}/persons/{person}` | [`V1\Accounts\ByAccount\PersonsApi::deleteByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PersonsApi.php#L71) |
| Retrieve a person | GET | `/v1/accounts/{account}/persons/{person}` | [`V1\Accounts\ByAccount\PersonsApi::getByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PersonsApi.php#L94) |
| Update a person | POST | `/v1/accounts/{account}/persons/{person}` | [`V1\Accounts\ByAccount\PersonsApi::postByAccountAndPerson()`](../src/Api/V1/Accounts/ByAccount/PersonsApi.php#L119) |
| Reject an account | POST | `/v1/accounts/{account}/reject` | [`V1\Accounts\ByAccount\RejectApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/RejectApi.php#L15) |
| Unreject an account | POST | `/v1/accounts/{account}/unreject` | [`V1\Accounts\ByAccount\UnrejectApi::postByAccount()`](../src/Api/V1/Accounts/ByAccount/UnrejectApi.php#L15) |
| List apple pay domains. | GET | `/v1/apple_pay/domains` | [`V1\ApplePay\DomainsApi::get()`](../src/Api/V1/ApplePay/DomainsApi.php#L18) |
| Create an apple pay domain. | POST | `/v1/apple_pay/domains` | [`V1\ApplePay\DomainsApi::post()`](../src/Api/V1/ApplePay/DomainsApi.php#L41) |
| Delete an apple pay domain. | DELETE | `/v1/apple_pay/domains/{domain}` | [`V1\ApplePay\DomainsApi::deleteByDomain()`](../src/Api/V1/ApplePay/DomainsApi.php#L65) |
| Retrieve an apple pay domain. | GET | `/v1/apple_pay/domains/{domain}` | [`V1\ApplePay\DomainsApi::getByDomain()`](../src/Api/V1/ApplePay/DomainsApi.php#L88) |
| List all application fees | GET | `/v1/application_fees` | [`V1\ApplicationFeesApi::get()`](../src/Api/V1/ApplicationFeesApi.php#L17) |
| Retrieve an application fee refund | GET | `/v1/application_fees/{fee}/refunds/{id}` | [`V1\ApplicationFees\ByFee\RefundsApi::getByFeeAndId()`](../src/Api/V1/ApplicationFees/ByFee/RefundsApi.php#L16) |
| Update an application fee refund | POST | `/v1/application_fees/{fee}/refunds/{id}` | [`V1\ApplicationFees\ByFee\RefundsApi::postByFeeAndId()`](../src/Api/V1/ApplicationFees/ByFee/RefundsApi.php#L41) |
| Retrieve an application fee | GET | `/v1/application_fees/{id}` | [`V1\ApplicationFeesApi::getById()`](../src/Api/V1/ApplicationFeesApi.php#L40) |
| PostApplicationFeesIdRefund | POST | `/v1/application_fees/{id}/refund` | [`V1\ApplicationFees\ById\RefundApi::postById()`](../src/Api/V1/ApplicationFees/ById/RefundApi.php#L15) |
| List all application fee refunds | GET | `/v1/application_fees/{id}/refunds` | [`V1\ApplicationFees\ById\RefundsApi::getById()`](../src/Api/V1/ApplicationFees/ById/RefundsApi.php#L17) |
| Create an application fee refund | POST | `/v1/application_fees/{id}/refunds` | [`V1\ApplicationFees\ById\RefundsApi::postById()`](../src/Api/V1/ApplicationFees/ById/RefundsApi.php#L42) |
| List all app installs | GET | `/v1/apps/installs` | [`V1\Apps\InstallsApi::get()`](../src/Api/V1/Apps/InstallsApi.php#L20) |
| Create an app install | POST | `/v1/apps/installs` | [`V1\Apps\InstallsApi::post()`](../src/Api/V1/Apps/InstallsApi.php#L43) |
| Retrieve an app install | GET | `/v1/apps/installs/{id}` | [`V1\Apps\InstallsApi::getById()`](../src/Api/V1/Apps/InstallsApi.php#L67) |
| Update an app install | POST | `/v1/apps/installs/{id}` | [`V1\Apps\InstallsApi::postById()`](../src/Api/V1/Apps/InstallsApi.php#L92) |
| Uninstall an app install | POST | `/v1/apps/installs/{id}/uninstall` | [`V1\Apps\Installs\ById\UninstallApi::postById()`](../src/Api/V1/Apps/Installs/ById/UninstallApi.php#L16) |
| List secrets | GET | `/v1/apps/secrets` | [`V1\Apps\SecretsApi::get()`](../src/Api/V1/Apps/SecretsApi.php#L17) |
| Set a Secret | POST | `/v1/apps/secrets` | [`V1\Apps\SecretsApi::post()`](../src/Api/V1/Apps/SecretsApi.php#L40) |
| Delete a Secret | POST | `/v1/apps/secrets/delete` | [`V1\Apps\Secrets\DeleteApi::post()`](../src/Api/V1/Apps/Secrets/DeleteApi.php#L15) |
| Find a Secret | GET | `/v1/apps/secrets/find` | [`V1\Apps\Secrets\FindApi::get()`](../src/Api/V1/Apps/Secrets/FindApi.php#L15) |
| Retrieve balance | GET | `/v1/balance` | [`V1\BalanceApi::get()`](../src/Api/V1/BalanceApi.php#L14) |
| List all balance transactions | GET | `/v1/balance/history` | [`V1\Balance\HistoryApi::get()`](../src/Api/V1/Balance/HistoryApi.php#L17) |
| Retrieve a balance transaction | GET | `/v1/balance/history/{id}` | [`V1\Balance\HistoryApi::getById()`](../src/Api/V1/Balance/HistoryApi.php#L40) |
| Retrieve balance settings | GET | `/v1/balance_settings` | [`V1\BalanceSettingsApi::get()`](../src/Api/V1/BalanceSettingsApi.php#L15) |
| Update balance settings | POST | `/v1/balance_settings` | [`V1\BalanceSettingsApi::post()`](../src/Api/V1/BalanceSettingsApi.php#L38) |
| List all balance transactions | GET | `/v1/balance_transactions` | [`V1\BalanceTransactionsApi::get()`](../src/Api/V1/BalanceTransactionsApi.php#L17) |
| Retrieve a balance transaction | GET | `/v1/balance_transactions/{id}` | [`V1\BalanceTransactionsApi::getById()`](../src/Api/V1/BalanceTransactionsApi.php#L40) |
| List billing alerts | GET | `/v1/billing/alerts` | [`V1\Billing\AlertsApi::get()`](../src/Api/V1/Billing/AlertsApi.php#L19) |
| Create a billing alert | POST | `/v1/billing/alerts` | [`V1\Billing\AlertsApi::post()`](../src/Api/V1/Billing/AlertsApi.php#L42) |
| Retrieve a billing alert | GET | `/v1/billing/alerts/{id}` | [`V1\Billing\AlertsApi::getById()`](../src/Api/V1/Billing/AlertsApi.php#L66) |
| Activate a billing alert | POST | `/v1/billing/alerts/{id}/activate` | [`V1\Billing\Alerts\ById\ActivateApi::postById()`](../src/Api/V1/Billing/Alerts/ById/ActivateApi.php#L16) |
| Archive a billing alert | POST | `/v1/billing/alerts/{id}/archive` | [`V1\Billing\Alerts\ById\ArchiveApi::postById()`](../src/Api/V1/Billing/Alerts/ById/ArchiveApi.php#L16) |
| Deactivate a billing alert | POST | `/v1/billing/alerts/{id}/deactivate` | [`V1\Billing\Alerts\ById\DeactivateApi::postById()`](../src/Api/V1/Billing/Alerts/ById/DeactivateApi.php#L16) |
| Retrieve the credit balance summary for a customer | GET | `/v1/billing/credit_balance_summary` | [`V1\Billing\CreditBalanceSummaryApi::get()`](../src/Api/V1/Billing/CreditBalanceSummaryApi.php#L15) |
| List credit balance transactions | GET | `/v1/billing/credit_balance_transactions` | [`V1\Billing\CreditBalanceTransactionsApi::get()`](../src/Api/V1/Billing/CreditBalanceTransactionsApi.php#L18) |
| Retrieve a credit balance transaction | GET | `/v1/billing/credit_balance_transactions/{id}` | [`V1\Billing\CreditBalanceTransactionsApi::getById()`](../src/Api/V1/Billing/CreditBalanceTransactionsApi.php#L41) |
| List credit grants | GET | `/v1/billing/credit_grants` | [`V1\Billing\CreditGrantsApi::get()`](../src/Api/V1/Billing/CreditGrantsApi.php#L20) |
| Create a credit grant | POST | `/v1/billing/credit_grants` | [`V1\Billing\CreditGrantsApi::post()`](../src/Api/V1/Billing/CreditGrantsApi.php#L43) |
| Retrieve a credit grant | GET | `/v1/billing/credit_grants/{id}` | [`V1\Billing\CreditGrantsApi::getById()`](../src/Api/V1/Billing/CreditGrantsApi.php#L67) |
| Update a credit grant | POST | `/v1/billing/credit_grants/{id}` | [`V1\Billing\CreditGrantsApi::postById()`](../src/Api/V1/Billing/CreditGrantsApi.php#L92) |
| Expire a credit grant | POST | `/v1/billing/credit_grants/{id}/expire` | [`V1\Billing\CreditGrants\ById\ExpireApi::postById()`](../src/Api/V1/Billing/CreditGrants/ById/ExpireApi.php#L16) |
| Void a credit grant | POST | `/v1/billing/credit_grants/{id}/void` | [`V1\Billing\CreditGrants\ById\VoidModelApi::postById()`](../src/Api/V1/Billing/CreditGrants/ById/VoidModelApi.php#L16) |
| List all feedback options | GET | `/v1/billing/feedback_options` | [`V1\Billing\FeedbackOptionsApi::get()`](../src/Api/V1/Billing/FeedbackOptionsApi.php#L20) |
| Create a feedback option | POST | `/v1/billing/feedback_options` | [`V1\Billing\FeedbackOptionsApi::post()`](../src/Api/V1/Billing/FeedbackOptionsApi.php#L43) |
| Retrieve a feedback option | GET | `/v1/billing/feedback_options/{id}` | [`V1\Billing\FeedbackOptionsApi::getById()`](../src/Api/V1/Billing/FeedbackOptionsApi.php#L67) |
| Update a feedback option | POST | `/v1/billing/feedback_options/{id}` | [`V1\Billing\FeedbackOptionsApi::postById()`](../src/Api/V1/Billing/FeedbackOptionsApi.php#L92) |
| Deactivate a feedback option | POST | `/v1/billing/feedback_options/{id}/deactivate` | [`V1\Billing\FeedbackOptions\ById\DeactivateApi::postById()`](../src/Api/V1/Billing/FeedbackOptions/ById/DeactivateApi.php#L16) |
| Create a billing meter event adjustment | POST | `/v1/billing/meter_event_adjustments` | [`V1\Billing\MeterEventAdjustmentsApi::post()`](../src/Api/V1/Billing/MeterEventAdjustmentsApi.php#L15) |
| Create a billing meter event | POST | `/v1/billing/meter_events` | [`V1\Billing\MeterEventsApi::post()`](../src/Api/V1/Billing/MeterEventsApi.php#L15) |
| List billing meters | GET | `/v1/billing/meters` | [`V1\Billing\MetersApi::get()`](../src/Api/V1/Billing/MetersApi.php#L20) |
| Create a billing meter | POST | `/v1/billing/meters` | [`V1\Billing\MetersApi::post()`](../src/Api/V1/Billing/MetersApi.php#L43) |
| Retrieve a billing meter | GET | `/v1/billing/meters/{id}` | [`V1\Billing\MetersApi::getById()`](../src/Api/V1/Billing/MetersApi.php#L67) |
| Update a billing meter | POST | `/v1/billing/meters/{id}` | [`V1\Billing\MetersApi::postById()`](../src/Api/V1/Billing/MetersApi.php#L92) |
| Deactivate a billing meter | POST | `/v1/billing/meters/{id}/deactivate` | [`V1\Billing\Meters\ById\DeactivateApi::postById()`](../src/Api/V1/Billing/Meters/ById/DeactivateApi.php#L16) |
| List billing meter event summaries | GET | `/v1/billing/meters/{id}/event_summaries` | [`V1\Billing\Meters\ById\EventSummariesApi::getById()`](../src/Api/V1/Billing/Meters/ById/EventSummariesApi.php#L16) |
| Reactivate a billing meter | POST | `/v1/billing/meters/{id}/reactivate` | [`V1\Billing\Meters\ById\ReactivateApi::postById()`](../src/Api/V1/Billing/Meters/ById/ReactivateApi.php#L16) |
| List portal configurations | GET | `/v1/billing_portal/configurations` | [`V1\BillingPortal\ConfigurationsApi::get()`](../src/Api/V1/BillingPortal/ConfigurationsApi.php#L20) |
| Create a portal configuration | POST | `/v1/billing_portal/configurations` | [`V1\BillingPortal\ConfigurationsApi::post()`](../src/Api/V1/BillingPortal/ConfigurationsApi.php#L43) |
| Retrieve a portal configuration | GET | `/v1/billing_portal/configurations/{configuration}` | [`V1\BillingPortal\ConfigurationsApi::getByConfiguration()`](../src/Api/V1/BillingPortal/ConfigurationsApi.php#L67) |
| Update a portal configuration | POST | `/v1/billing_portal/configurations/{configuration}` | [`V1\BillingPortal\ConfigurationsApi::postByConfiguration()`](../src/Api/V1/BillingPortal/ConfigurationsApi.php#L92) |
| Create a portal session | POST | `/v1/billing_portal/sessions` | [`V1\BillingPortal\SessionsApi::post()`](../src/Api/V1/BillingPortal/SessionsApi.php#L15) |
| List all charges | GET | `/v1/charges` | [`V1\ChargesApi::get()`](../src/Api/V1/ChargesApi.php#L19) |
| Create a charge | POST | `/v1/charges` | [`V1\ChargesApi::post()`](../src/Api/V1/ChargesApi.php#L42) |
| Search charges | GET | `/v1/charges/search` | [`V1\Charges\SearchApi::get()`](../src/Api/V1/Charges/SearchApi.php#L15) |
| Retrieve a charge | GET | `/v1/charges/{charge}` | [`V1\ChargesApi::getByCharge()`](../src/Api/V1/ChargesApi.php#L66) |
| Update a charge | POST | `/v1/charges/{charge}` | [`V1\ChargesApi::postByCharge()`](../src/Api/V1/ChargesApi.php#L91) |
| Capture a charge | POST | `/v1/charges/{charge}/capture` | [`V1\Charges\ByCharge\CaptureApi::postByCharge()`](../src/Api/V1/Charges/ByCharge/CaptureApi.php#L15) |
| Retrieve a dispute for a specified charge. | GET | `/v1/charges/{charge}/dispute` | [`V1\Charges\ByCharge\DisputeApi::getByCharge()`](../src/Api/V1/Charges/ByCharge/DisputeApi.php#L16) |
| PostChargesChargeDispute | POST | `/v1/charges/{charge}/dispute` | [`V1\Charges\ByCharge\DisputeApi::postByCharge()`](../src/Api/V1/Charges/ByCharge/DisputeApi.php#L41) |
| PostChargesChargeDisputeClose | POST | `/v1/charges/{charge}/dispute/close` | [`V1\Charges\ByCharge\Dispute\CloseApi::postByCharge()`](../src/Api/V1/Charges/ByCharge/Dispute/CloseApi.php#L15) |
| Create a refund | POST | `/v1/charges/{charge}/refund` | [`V1\Charges\ByCharge\RefundApi::postByCharge()`](../src/Api/V1/Charges/ByCharge/RefundApi.php#L15) |
| List all refunds | GET | `/v1/charges/{charge}/refunds` | [`V1\Charges\ByCharge\RefundsApi::getByCharge()`](../src/Api/V1/Charges/ByCharge/RefundsApi.php#L20) |
| Create a refund | POST | `/v1/charges/{charge}/refunds` | [`V1\Charges\ByCharge\RefundsApi::postByCharge()`](../src/Api/V1/Charges/ByCharge/RefundsApi.php#L45) |
| Retrieves the details of an existing refund. | GET | `/v1/charges/{charge}/refunds/{refund}` | [`V1\Charges\ByCharge\RefundsApi::getByChargeAndRefund()`](../src/Api/V1/Charges/ByCharge/RefundsApi.php#L71) |
| Update a specified refund. | POST | `/v1/charges/{charge}/refunds/{refund}` | [`V1\Charges\ByCharge\RefundsApi::postByChargeAndRefund()`](../src/Api/V1/Charges/ByCharge/RefundsApi.php#L96) |
| List all Checkout Sessions | GET | `/v1/checkout/sessions` | [`V1\Checkout\SessionsApi::get()`](../src/Api/V1/Checkout/SessionsApi.php#L20) |
| Create a Checkout Session | POST | `/v1/checkout/sessions` | [`V1\Checkout\SessionsApi::post()`](../src/Api/V1/Checkout/SessionsApi.php#L43) |
| Retrieve a Checkout Session | GET | `/v1/checkout/sessions/{session}` | [`V1\Checkout\SessionsApi::getBySession()`](../src/Api/V1/Checkout/SessionsApi.php#L67) |
| Update a Checkout Session | POST | `/v1/checkout/sessions/{session}` | [`V1\Checkout\SessionsApi::postBySession()`](../src/Api/V1/Checkout/SessionsApi.php#L92) |
| Expire a Checkout Session | POST | `/v1/checkout/sessions/{session}/expire` | [`V1\Checkout\Sessions\BySession\ExpireApi::postBySession()`](../src/Api/V1/Checkout/Sessions/BySession/ExpireApi.php#L16) |
| Retrieve a Checkout Session's line items | GET | `/v1/checkout/sessions/{session}/line_items` | [`V1\Checkout\Sessions\BySession\LineItemsApi::getBySession()`](../src/Api/V1/Checkout/Sessions/BySession/LineItemsApi.php#L16) |
| List orders | GET | `/v1/climate/orders` | [`V1\Climate\OrdersApi::get()`](../src/Api/V1/Climate/OrdersApi.php#L20) |
| Create an order | POST | `/v1/climate/orders` | [`V1\Climate\OrdersApi::post()`](../src/Api/V1/Climate/OrdersApi.php#L43) |
| Retrieve an order | GET | `/v1/climate/orders/{order}` | [`V1\Climate\OrdersApi::getByOrder()`](../src/Api/V1/Climate/OrdersApi.php#L67) |
| Update an order | POST | `/v1/climate/orders/{order}` | [`V1\Climate\OrdersApi::postByOrder()`](../src/Api/V1/Climate/OrdersApi.php#L92) |
| Cancel an order | POST | `/v1/climate/orders/{order}/cancel` | [`V1\Climate\Orders\ByOrder\CancelApi::postByOrder()`](../src/Api/V1/Climate/Orders/ByOrder/CancelApi.php#L16) |
| List products | GET | `/v1/climate/products` | [`V1\Climate\ProductsApi::get()`](../src/Api/V1/Climate/ProductsApi.php#L18) |
| Retrieve a product | GET | `/v1/climate/products/{product}` | [`V1\Climate\ProductsApi::getByProduct()`](../src/Api/V1/Climate/ProductsApi.php#L41) |
| List suppliers | GET | `/v1/climate/suppliers` | [`V1\Climate\SuppliersApi::get()`](../src/Api/V1/Climate/SuppliersApi.php#L18) |
| Retrieve a supplier | GET | `/v1/climate/suppliers/{supplier}` | [`V1\Climate\SuppliersApi::getBySupplier()`](../src/Api/V1/Climate/SuppliersApi.php#L41) |
| Retrieve a ConfirmationToken | GET | `/v1/confirmation_tokens/{confirmation_token}` | [`V1\ConfirmationTokensApi::getByConfirmationToken()`](../src/Api/V1/ConfirmationTokensApi.php#L15) |
| List Country Specs | GET | `/v1/country_specs` | [`V1\CountrySpecsApi::get()`](../src/Api/V1/CountrySpecsApi.php#L17) |
| Retrieve a Country Spec | GET | `/v1/country_specs/{country}` | [`V1\CountrySpecsApi::getByCountry()`](../src/Api/V1/CountrySpecsApi.php#L40) |
| List all coupons | GET | `/v1/coupons` | [`V1\CouponsApi::get()`](../src/Api/V1/CouponsApi.php#L19) |
| Create a coupon | POST | `/v1/coupons` | [`V1\CouponsApi::post()`](../src/Api/V1/CouponsApi.php#L42) |
| Delete a coupon | DELETE | `/v1/coupons/{coupon}` | [`V1\CouponsApi::deleteByCoupon()`](../src/Api/V1/CouponsApi.php#L66) |
| Retrieve a coupon | GET | `/v1/coupons/{coupon}` | [`V1\CouponsApi::getByCoupon()`](../src/Api/V1/CouponsApi.php#L89) |
| Update a coupon | POST | `/v1/coupons/{coupon}` | [`V1\CouponsApi::postByCoupon()`](../src/Api/V1/CouponsApi.php#L114) |
| List all credit notes | GET | `/v1/credit_notes` | [`V1\CreditNotesApi::get()`](../src/Api/V1/CreditNotesApi.php#L19) |
| Create a credit note | POST | `/v1/credit_notes` | [`V1\CreditNotesApi::post()`](../src/Api/V1/CreditNotesApi.php#L42) |
| Preview a credit note | GET | `/v1/credit_notes/preview` | [`V1\CreditNotes\PreviewApi::get()`](../src/Api/V1/CreditNotes/PreviewApi.php#L14) |
| Retrieve a credit note preview's line items | GET | `/v1/credit_notes/preview/lines` | [`V1\CreditNotes\Preview\LinesApi::get()`](../src/Api/V1/CreditNotes/Preview/LinesApi.php#L15) |
| Retrieve a credit note's line items | GET | `/v1/credit_notes/{credit_note}/lines` | [`V1\CreditNotes\ByCreditNote\LinesApi::getByCreditNote()`](../src/Api/V1/CreditNotes/ByCreditNote/LinesApi.php#L16) |
| Retrieve a credit note | GET | `/v1/credit_notes/{id}` | [`V1\CreditNotesApi::getById()`](../src/Api/V1/CreditNotesApi.php#L66) |
| Update a credit note | POST | `/v1/credit_notes/{id}` | [`V1\CreditNotesApi::postById()`](../src/Api/V1/CreditNotesApi.php#L91) |
| Void a credit note | POST | `/v1/credit_notes/{id}/void` | [`V1\CreditNotes\ById\VoidModelApi::postById()`](../src/Api/V1/CreditNotes/ById/VoidModelApi.php#L15) |
| Create a Customer Session | POST | `/v1/customer_sessions` | [`V1\CustomerSessionsApi::post()`](../src/Api/V1/CustomerSessionsApi.php#L14) |
| List all customers | GET | `/v1/customers` | [`V1\CustomersApi::get()`](../src/Api/V1/CustomersApi.php#L20) |
| Create a customer | POST | `/v1/customers` | [`V1\CustomersApi::post()`](../src/Api/V1/CustomersApi.php#L43) |
| Search customers | GET | `/v1/customers/search` | [`V1\Customers\SearchApi::get()`](../src/Api/V1/Customers/SearchApi.php#L15) |
| Delete a customer | DELETE | `/v1/customers/{customer}` | [`V1\CustomersApi::deleteByCustomer()`](../src/Api/V1/CustomersApi.php#L67) |
| Retrieve a customer | GET | `/v1/customers/{customer}` | [`V1\CustomersApi::getByCustomer()`](../src/Api/V1/CustomersApi.php#L90) |
| Update a customer | POST | `/v1/customers/{customer}` | [`V1\CustomersApi::postByCustomer()`](../src/Api/V1/CustomersApi.php#L115) |
| List customer balance transactions | GET | `/v1/customers/{customer}/balance_transactions` | [`V1\Customers\ByCustomer\BalanceTransactionsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/BalanceTransactionsApi.php#L22) |
| Create a customer balance transaction | POST | `/v1/customers/{customer}/balance_transactions` | [`V1\Customers\ByCustomer\BalanceTransactionsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/BalanceTransactionsApi.php#L47) |
| Retrieve a customer balance transaction | GET | `/v1/customers/{customer}/balance_transactions/{transaction}` | [`V1\Customers\ByCustomer\BalanceTransactionsApi::getByCustomerAndTransaction()`](../src/Api/V1/Customers/ByCustomer/BalanceTransactionsApi.php#L73) |
| Update a customer credit balance transaction | POST | `/v1/customers/{customer}/balance_transactions/{transaction}` | [`V1\Customers\ByCustomer\BalanceTransactionsApi::postByCustomerAndTransaction()`](../src/Api/V1/Customers/ByCustomer/BalanceTransactionsApi.php#L98) |
| List all bank accounts | GET | `/v1/customers/{customer}/bank_accounts` | [`V1\Customers\ByCustomer\BankAccountsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/BankAccountsApi.php#L21) |
| Create a card | POST | `/v1/customers/{customer}/bank_accounts` | [`V1\Customers\ByCustomer\BankAccountsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/BankAccountsApi.php#L46) |
| Delete a customer source | DELETE | `/v1/customers/{customer}/bank_accounts/{id}` | [`V1\Customers\ByCustomer\BankAccountsApi::deleteByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/BankAccountsApi.php#L72) |
| Retrieve a bank account | GET | `/v1/customers/{customer}/bank_accounts/{id}` | [`V1\Customers\ByCustomer\BankAccountsApi::getByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/BankAccountsApi.php#L98) |
| Update a card | POST | `/v1/customers/{customer}/bank_accounts/{id}` | [`V1\Customers\ByCustomer\BankAccountsApi::postByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/BankAccountsApi.php#L123) |
| Verify a bank account | POST | `/v1/customers/{customer}/bank_accounts/{id}/verify` | [`V1\Customers\ByCustomer\BankAccounts\ById\VerifyApi::postByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/BankAccounts/ById/VerifyApi.php#L15) |
| List all cards | GET | `/v1/customers/{customer}/cards` | [`V1\Customers\ByCustomer\CardsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/CardsApi.php#L21) |
| Create a card | POST | `/v1/customers/{customer}/cards` | [`V1\Customers\ByCustomer\CardsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/CardsApi.php#L46) |
| Delete a customer source | DELETE | `/v1/customers/{customer}/cards/{id}` | [`V1\Customers\ByCustomer\CardsApi::deleteByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/CardsApi.php#L72) |
| Retrieve a card | GET | `/v1/customers/{customer}/cards/{id}` | [`V1\Customers\ByCustomer\CardsApi::getByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/CardsApi.php#L98) |
| Update a card | POST | `/v1/customers/{customer}/cards/{id}` | [`V1\Customers\ByCustomer\CardsApi::postByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/CardsApi.php#L123) |
| Retrieve a cash balance | GET | `/v1/customers/{customer}/cash_balance` | [`V1\Customers\ByCustomer\CashBalanceApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/CashBalanceApi.php#L16) |
| Update a cash balance's settings | POST | `/v1/customers/{customer}/cash_balance` | [`V1\Customers\ByCustomer\CashBalanceApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/CashBalanceApi.php#L41) |
| List cash balance transactions | GET | `/v1/customers/{customer}/cash_balance_transactions` | [`V1\Customers\ByCustomer\CashBalanceTransactionsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/CashBalanceTransactionsApi.php#L18) |
| Retrieve a cash balance transaction | GET | `/v1/customers/{customer}/cash_balance_transactions/{transaction}` | [`V1\Customers\ByCustomer\CashBalanceTransactionsApi::getByCustomerAndTransaction()`](../src/Api/V1/Customers/ByCustomer/CashBalanceTransactionsApi.php#L43) |
| Delete a customer discount | DELETE | `/v1/customers/{customer}/discount` | [`V1\Customers\ByCustomer\DiscountApi::deleteByCustomer()`](../src/Api/V1/Customers/ByCustomer/DiscountApi.php#L15) |
| GetCustomersCustomerDiscount | GET | `/v1/customers/{customer}/discount` | [`V1\Customers\ByCustomer\DiscountApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/DiscountApi.php#L38) |
| Create or retrieve funding instructions for a customer cash balance | POST | `/v1/customers/{customer}/funding_instructions` | [`V1\Customers\ByCustomer\FundingInstructionsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/FundingInstructionsApi.php#L15) |
| List a Customer's PaymentMethods | GET | `/v1/customers/{customer}/payment_methods` | [`V1\Customers\ByCustomer\PaymentMethodsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/PaymentMethodsApi.php#L18) |
| Retrieve a Customer's PaymentMethod | GET | `/v1/customers/{customer}/payment_methods/{payment_method}` | [`V1\Customers\ByCustomer\PaymentMethodsApi::getByCustomerAndPaymentMethod()`](../src/Api/V1/Customers/ByCustomer/PaymentMethodsApi.php#L43) |
| List sources for a specified customer. | GET | `/v1/customers/{customer}/sources` | [`V1\Customers\ByCustomer\SourcesApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/SourcesApi.php#L21) |
| Create a card | POST | `/v1/customers/{customer}/sources` | [`V1\Customers\ByCustomer\SourcesApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/SourcesApi.php#L46) |
| Delete a customer source | DELETE | `/v1/customers/{customer}/sources/{id}` | [`V1\Customers\ByCustomer\SourcesApi::deleteByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/SourcesApi.php#L72) |
| Retrieve a specified source for a given customer. | GET | `/v1/customers/{customer}/sources/{id}` | [`V1\Customers\ByCustomer\SourcesApi::getByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/SourcesApi.php#L98) |
| Update a card | POST | `/v1/customers/{customer}/sources/{id}` | [`V1\Customers\ByCustomer\SourcesApi::postByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/SourcesApi.php#L123) |
| Verify a bank account | POST | `/v1/customers/{customer}/sources/{id}/verify` | [`V1\Customers\ByCustomer\Sources\ById\VerifyApi::postByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/Sources/ById/VerifyApi.php#L15) |
| List active subscriptions | GET | `/v1/customers/{customer}/subscriptions` | [`V1\Customers\ByCustomer\SubscriptionsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/SubscriptionsApi.php#L22) |
| Create a subscription | POST | `/v1/customers/{customer}/subscriptions` | [`V1\Customers\ByCustomer\SubscriptionsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/SubscriptionsApi.php#L47) |
| Cancel a subscription | DELETE | `/v1/customers/{customer}/subscriptions/{subscription_exposed_id}` | [`V1\Customers\ByCustomer\SubscriptionsApi::deleteByCustomerAndSubscriptionExposedId()`](../src/Api/V1/Customers/ByCustomer/SubscriptionsApi.php#L73) |
| Retrieve a subscription | GET | `/v1/customers/{customer}/subscriptions/{subscription_exposed_id}` | [`V1\Customers\ByCustomer\SubscriptionsApi::getByCustomerAndSubscriptionExposedId()`](../src/Api/V1/Customers/ByCustomer/SubscriptionsApi.php#L99) |
| Update a subscription on a customer | POST | `/v1/customers/{customer}/subscriptions/{subscription_exposed_id}` | [`V1\Customers\ByCustomer\SubscriptionsApi::postByCustomerAndSubscriptionExposedId()`](../src/Api/V1/Customers/ByCustomer/SubscriptionsApi.php#L124) |
| Delete a customer discount | DELETE | `/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount` | [`V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\DiscountApi::deleteByCustomerAndSubscriptionExposedId()`](../src/Api/V1/Customers/ByCustomer/Subscriptions/BySubscriptionExposedId/DiscountApi.php#L15) |
| GetCustomersCustomerSubscriptionsSubscriptionExposedIdDiscount | GET | `/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount` | [`V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\DiscountApi::getByCustomerAndSubscriptionExposedId()`](../src/Api/V1/Customers/ByCustomer/Subscriptions/BySubscriptionExposedId/DiscountApi.php#L38) |
| List all Customer tax IDs | GET | `/v1/customers/{customer}/tax_ids` | [`V1\Customers\ByCustomer\TaxIdsApi::getByCustomer()`](../src/Api/V1/Customers/ByCustomer/TaxIdsApi.php#L19) |
| Create a Customer tax ID | POST | `/v1/customers/{customer}/tax_ids` | [`V1\Customers\ByCustomer\TaxIdsApi::postByCustomer()`](../src/Api/V1/Customers/ByCustomer/TaxIdsApi.php#L44) |
| Delete a Customer tax ID | DELETE | `/v1/customers/{customer}/tax_ids/{id}` | [`V1\Customers\ByCustomer\TaxIdsApi::deleteByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/TaxIdsApi.php#L70) |
| Retrieve a Customer tax ID | GET | `/v1/customers/{customer}/tax_ids/{id}` | [`V1\Customers\ByCustomer\TaxIdsApi::getByCustomerAndId()`](../src/Api/V1/Customers/ByCustomer/TaxIdsApi.php#L93) |
| List all disputes | GET | `/v1/disputes` | [`V1\DisputesApi::get()`](../src/Api/V1/DisputesApi.php#L18) |
| Retrieve a dispute | GET | `/v1/disputes/{dispute}` | [`V1\DisputesApi::getByDispute()`](../src/Api/V1/DisputesApi.php#L41) |
| Update a dispute | POST | `/v1/disputes/{dispute}` | [`V1\DisputesApi::postByDispute()`](../src/Api/V1/DisputesApi.php#L66) |
| Close a dispute | POST | `/v1/disputes/{dispute}/close` | [`V1\Disputes\ByDispute\CloseApi::postByDispute()`](../src/Api/V1/Disputes/ByDispute/CloseApi.php#L15) |
| List all active entitlements | GET | `/v1/entitlements/active_entitlements` | [`V1\Entitlements\ActiveEntitlementsApi::get()`](../src/Api/V1/Entitlements/ActiveEntitlementsApi.php#L18) |
| Retrieve an active entitlement | GET | `/v1/entitlements/active_entitlements/{id}` | [`V1\Entitlements\ActiveEntitlementsApi::getById()`](../src/Api/V1/Entitlements/ActiveEntitlementsApi.php#L41) |
| List all features | GET | `/v1/entitlements/features` | [`V1\Entitlements\FeaturesApi::get()`](../src/Api/V1/Entitlements/FeaturesApi.php#L20) |
| Create a feature | POST | `/v1/entitlements/features` | [`V1\Entitlements\FeaturesApi::post()`](../src/Api/V1/Entitlements/FeaturesApi.php#L43) |
| Retrieve a feature | GET | `/v1/entitlements/features/{id}` | [`V1\Entitlements\FeaturesApi::getById()`](../src/Api/V1/Entitlements/FeaturesApi.php#L67) |
| Updates a feature | POST | `/v1/entitlements/features/{id}` | [`V1\Entitlements\FeaturesApi::postById()`](../src/Api/V1/Entitlements/FeaturesApi.php#L92) |
| Create an ephemeral key | POST | `/v1/ephemeral_keys` | [`V1\EphemeralKeysApi::post()`](../src/Api/V1/EphemeralKeysApi.php#L16) |
| Immediately invalidate an ephemeral key | DELETE | `/v1/ephemeral_keys/{key}` | [`V1\EphemeralKeysApi::deleteByKey()`](../src/Api/V1/EphemeralKeysApi.php#L40) |
| List all events | GET | `/v1/events` | [`V1\EventsApi::get()`](../src/Api/V1/EventsApi.php#L17) |
| Retrieve an event | GET | `/v1/events/{id}` | [`V1\EventsApi::getById()`](../src/Api/V1/EventsApi.php#L40) |
| List all exchange rates | GET | `/v1/exchange_rates` | [`V1\ExchangeRatesApi::get()`](../src/Api/V1/ExchangeRatesApi.php#L17) |
| Retrieve an exchange rate | GET | `/v1/exchange_rates/{rate_id}` | [`V1\ExchangeRatesApi::getByRateId()`](../src/Api/V1/ExchangeRatesApi.php#L40) |
| Update a bank account | POST | `/v1/external_accounts/{id}` | [`V1\ExternalAccountsApi::postById()`](../src/Api/V1/ExternalAccountsApi.php#L16) |
| List all file links | GET | `/v1/file_links` | [`V1\FileLinksApi::get()`](../src/Api/V1/FileLinksApi.php#L19) |
| Create a file link | POST | `/v1/file_links` | [`V1\FileLinksApi::post()`](../src/Api/V1/FileLinksApi.php#L42) |
| Retrieve a file link | GET | `/v1/file_links/{link}` | [`V1\FileLinksApi::getByLink()`](../src/Api/V1/FileLinksApi.php#L66) |
| Update a file link | POST | `/v1/file_links/{link}` | [`V1\FileLinksApi::postByLink()`](../src/Api/V1/FileLinksApi.php#L91) |
| List all files | GET | `/v1/files` | [`V1\FilesApi::get()`](../src/Api/V1/FilesApi.php#L18) |
| Create a file | POST | `/v1/files` | [`V1\FilesApi::post()`](../src/Api/V1/FilesApi.php#L41) |
| Retrieve a file | GET | `/v1/files/{file}` | [`V1\FilesApi::getByFile()`](../src/Api/V1/FilesApi.php#L66) |
| List Accounts | GET | `/v1/financial_connections/accounts` | [`V1\FinancialConnections\AccountsApi::get()`](../src/Api/V1/FinancialConnections/AccountsApi.php#L18) |
| Retrieve an Account | GET | `/v1/financial_connections/accounts/{account}` | [`V1\FinancialConnections\AccountsApi::getByAccount()`](../src/Api/V1/FinancialConnections/AccountsApi.php#L41) |
| Disconnect an Account | POST | `/v1/financial_connections/accounts/{account}/disconnect` | [`V1\FinancialConnections\Accounts\ByAccount\DisconnectApi::postByAccount()`](../src/Api/V1/FinancialConnections/Accounts/ByAccount/DisconnectApi.php#L16) |
| List Account Owners | GET | `/v1/financial_connections/accounts/{account}/owners` | [`V1\FinancialConnections\Accounts\ByAccount\OwnersApi::getByAccount()`](../src/Api/V1/FinancialConnections/Accounts/ByAccount/OwnersApi.php#L16) |
| Refresh Account data | POST | `/v1/financial_connections/accounts/{account}/refresh` | [`V1\FinancialConnections\Accounts\ByAccount\RefreshApi::postByAccount()`](../src/Api/V1/FinancialConnections/Accounts/ByAccount/RefreshApi.php#L16) |
| Subscribe to data refreshes for an Account | POST | `/v1/financial_connections/accounts/{account}/subscribe` | [`V1\FinancialConnections\Accounts\ByAccount\SubscribeApi::postByAccount()`](../src/Api/V1/FinancialConnections/Accounts/ByAccount/SubscribeApi.php#L16) |
| Unsubscribe from data refreshes for an Account | POST | `/v1/financial_connections/accounts/{account}/unsubscribe` | [`V1\FinancialConnections\Accounts\ByAccount\UnsubscribeApi::postByAccount()`](../src/Api/V1/FinancialConnections/Accounts/ByAccount/UnsubscribeApi.php#L16) |
| Create a Session | POST | `/v1/financial_connections/sessions` | [`V1\FinancialConnections\SessionsApi::post()`](../src/Api/V1/FinancialConnections/SessionsApi.php#L17) |
| Retrieve a Session | GET | `/v1/financial_connections/sessions/{session}` | [`V1\FinancialConnections\SessionsApi::getBySession()`](../src/Api/V1/FinancialConnections/SessionsApi.php#L41) |
| List Transactions | GET | `/v1/financial_connections/transactions` | [`V1\FinancialConnections\TransactionsApi::get()`](../src/Api/V1/FinancialConnections/TransactionsApi.php#L18) |
| Retrieve a Transaction | GET | `/v1/financial_connections/transactions/{transaction}` | [`V1\FinancialConnections\TransactionsApi::getByTransaction()`](../src/Api/V1/FinancialConnections/TransactionsApi.php#L41) |
| List all ForwardingRequests | GET | `/v1/forwarding/requests` | [`V1\Forwarding\RequestsApi::get()`](../src/Api/V1/Forwarding/RequestsApi.php#L19) |
| Create a ForwardingRequest | POST | `/v1/forwarding/requests` | [`V1\Forwarding\RequestsApi::post()`](../src/Api/V1/Forwarding/RequestsApi.php#L42) |
| Retrieve a ForwardingRequest | GET | `/v1/forwarding/requests/{id}` | [`V1\Forwarding\RequestsApi::getById()`](../src/Api/V1/Forwarding/RequestsApi.php#L66) |
| List VerificationReports | GET | `/v1/identity/verification_reports` | [`V1\Identity\VerificationReportsApi::get()`](../src/Api/V1/Identity/VerificationReportsApi.php#L18) |
| Retrieve a VerificationReport | GET | `/v1/identity/verification_reports/{report}` | [`V1\Identity\VerificationReportsApi::getByReport()`](../src/Api/V1/Identity/VerificationReportsApi.php#L41) |
| List VerificationSessions | GET | `/v1/identity/verification_sessions` | [`V1\Identity\VerificationSessionsApi::get()`](../src/Api/V1/Identity/VerificationSessionsApi.php#L20) |
| Create a VerificationSession | POST | `/v1/identity/verification_sessions` | [`V1\Identity\VerificationSessionsApi::post()`](../src/Api/V1/Identity/VerificationSessionsApi.php#L43) |
| Retrieve a VerificationSession | GET | `/v1/identity/verification_sessions/{session}` | [`V1\Identity\VerificationSessionsApi::getBySession()`](../src/Api/V1/Identity/VerificationSessionsApi.php#L67) |
| Update a VerificationSession | POST | `/v1/identity/verification_sessions/{session}` | [`V1\Identity\VerificationSessionsApi::postBySession()`](../src/Api/V1/Identity/VerificationSessionsApi.php#L92) |
| Cancel a VerificationSession | POST | `/v1/identity/verification_sessions/{session}/cancel` | [`V1\Identity\VerificationSessions\BySession\CancelApi::postBySession()`](../src/Api/V1/Identity/VerificationSessions/BySession/CancelApi.php#L16) |
| Redact a VerificationSession | POST | `/v1/identity/verification_sessions/{session}/redact` | [`V1\Identity\VerificationSessions\BySession\RedactApi::postBySession()`](../src/Api/V1/Identity/VerificationSessions/BySession/RedactApi.php#L16) |
| List all payments for an invoice | GET | `/v1/invoice_payments` | [`V1\InvoicePaymentsApi::get()`](../src/Api/V1/InvoicePaymentsApi.php#L17) |
| Retrieve an InvoicePayment | GET | `/v1/invoice_payments/{invoice_payment}` | [`V1\InvoicePaymentsApi::getByInvoicePayment()`](../src/Api/V1/InvoicePaymentsApi.php#L40) |
| List all invoice rendering templates | GET | `/v1/invoice_rendering_templates` | [`V1\InvoiceRenderingTemplatesApi::get()`](../src/Api/V1/InvoiceRenderingTemplatesApi.php#L17) |
| Retrieve an invoice rendering template | GET | `/v1/invoice_rendering_templates/{template}` | [`V1\InvoiceRenderingTemplatesApi::getByTemplate()`](../src/Api/V1/InvoiceRenderingTemplatesApi.php#L40) |
| Archive an invoice rendering template | POST | `/v1/invoice_rendering_templates/{template}/archive` | [`V1\InvoiceRenderingTemplates\ByTemplate\ArchiveApi::postByTemplate()`](../src/Api/V1/InvoiceRenderingTemplates/ByTemplate/ArchiveApi.php#L15) |
| Unarchive an invoice rendering template | POST | `/v1/invoice_rendering_templates/{template}/unarchive` | [`V1\InvoiceRenderingTemplates\ByTemplate\UnarchiveApi::postByTemplate()`](../src/Api/V1/InvoiceRenderingTemplates/ByTemplate/UnarchiveApi.php#L15) |
| List all invoice items | GET | `/v1/invoiceitems` | [`V1\InvoiceitemsApi::get()`](../src/Api/V1/InvoiceitemsApi.php#L19) |
| Create an invoice item | POST | `/v1/invoiceitems` | [`V1\InvoiceitemsApi::post()`](../src/Api/V1/InvoiceitemsApi.php#L42) |
| Delete an invoice item | DELETE | `/v1/invoiceitems/{invoiceitem}` | [`V1\InvoiceitemsApi::deleteByInvoiceitem()`](../src/Api/V1/InvoiceitemsApi.php#L66) |
| Retrieve an invoice item | GET | `/v1/invoiceitems/{invoiceitem}` | [`V1\InvoiceitemsApi::getByInvoiceitem()`](../src/Api/V1/InvoiceitemsApi.php#L89) |
| Update an invoice item | POST | `/v1/invoiceitems/{invoiceitem}` | [`V1\InvoiceitemsApi::postByInvoiceitem()`](../src/Api/V1/InvoiceitemsApi.php#L114) |
| List all invoices | GET | `/v1/invoices` | [`V1\InvoicesApi::get()`](../src/Api/V1/InvoicesApi.php#L19) |
| Create an invoice | POST | `/v1/invoices` | [`V1\InvoicesApi::post()`](../src/Api/V1/InvoicesApi.php#L42) |
| Create a preview invoice | POST | `/v1/invoices/create_preview` | [`V1\Invoices\CreatePreviewApi::post()`](../src/Api/V1/Invoices/CreatePreviewApi.php#L14) |
| Search invoices | GET | `/v1/invoices/search` | [`V1\Invoices\SearchApi::get()`](../src/Api/V1/Invoices/SearchApi.php#L15) |
| Delete a draft invoice | DELETE | `/v1/invoices/{invoice}` | [`V1\InvoicesApi::deleteByInvoice()`](../src/Api/V1/InvoicesApi.php#L66) |
| Retrieve an invoice | GET | `/v1/invoices/{invoice}` | [`V1\InvoicesApi::getByInvoice()`](../src/Api/V1/InvoicesApi.php#L89) |
| Update an invoice | POST | `/v1/invoices/{invoice}` | [`V1\InvoicesApi::postByInvoice()`](../src/Api/V1/InvoicesApi.php#L114) |
| Bulk add invoice line items | POST | `/v1/invoices/{invoice}/add_lines` | [`V1\Invoices\ByInvoice\AddLinesApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/AddLinesApi.php#L15) |
| Attach a payment to an Invoice | POST | `/v1/invoices/{invoice}/attach_payment` | [`V1\Invoices\ByInvoice\AttachPaymentApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/AttachPaymentApi.php#L15) |
| Finalize an invoice | POST | `/v1/invoices/{invoice}/finalize` | [`V1\Invoices\ByInvoice\FinalizeApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/FinalizeApi.php#L15) |
| Retrieve an invoice's line items | GET | `/v1/invoices/{invoice}/lines` | [`V1\Invoices\ByInvoice\LinesApi::getByInvoice()`](../src/Api/V1/Invoices/ByInvoice/LinesApi.php#L18) |
| Update an invoice's line item | POST | `/v1/invoices/{invoice}/lines/{line_item_id}` | [`V1\Invoices\ByInvoice\LinesApi::postByInvoiceAndLineItemId()`](../src/Api/V1/Invoices/ByInvoice/LinesApi.php#L43) |
| Mark an invoice as uncollectible | POST | `/v1/invoices/{invoice}/mark_uncollectible` | [`V1\Invoices\ByInvoice\MarkUncollectibleApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/MarkUncollectibleApi.php#L15) |
| Pay an invoice | POST | `/v1/invoices/{invoice}/pay` | [`V1\Invoices\ByInvoice\PayApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/PayApi.php#L15) |
| Bulk remove invoice line items | POST | `/v1/invoices/{invoice}/remove_lines` | [`V1\Invoices\ByInvoice\RemoveLinesApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/RemoveLinesApi.php#L15) |
| Send an invoice for manual payment | POST | `/v1/invoices/{invoice}/send` | [`V1\Invoices\ByInvoice\SendApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/SendApi.php#L15) |
| Bulk update invoice line items | POST | `/v1/invoices/{invoice}/update_lines` | [`V1\Invoices\ByInvoice\UpdateLinesApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/UpdateLinesApi.php#L15) |
| Void an invoice | POST | `/v1/invoices/{invoice}/void` | [`V1\Invoices\ByInvoice\VoidModelApi::postByInvoice()`](../src/Api/V1/Invoices/ByInvoice/VoidModelApi.php#L15) |
| List all authorizations | GET | `/v1/issuing/authorizations` | [`V1\Issuing\AuthorizationsApi::get()`](../src/Api/V1/Issuing/AuthorizationsApi.php#L19) |
| Retrieve an authorization | GET | `/v1/issuing/authorizations/{authorization}` | [`V1\Issuing\AuthorizationsApi::getByAuthorization()`](../src/Api/V1/Issuing/AuthorizationsApi.php#L42) |
| Update an authorization | POST | `/v1/issuing/authorizations/{authorization}` | [`V1\Issuing\AuthorizationsApi::postByAuthorization()`](../src/Api/V1/Issuing/AuthorizationsApi.php#L67) |
| Approve an authorization | POST | `/v1/issuing/authorizations/{authorization}/approve` | [`V1\Issuing\Authorizations\ByAuthorization\ApproveApi::postByAuthorization()`](../src/Api/V1/Issuing/Authorizations/ByAuthorization/ApproveApi.php#L16) |
| Decline an authorization | POST | `/v1/issuing/authorizations/{authorization}/decline` | [`V1\Issuing\Authorizations\ByAuthorization\DeclineApi::postByAuthorization()`](../src/Api/V1/Issuing/Authorizations/ByAuthorization/DeclineApi.php#L16) |
| List all cardholders | GET | `/v1/issuing/cardholders` | [`V1\Issuing\CardholdersApi::get()`](../src/Api/V1/Issuing/CardholdersApi.php#L20) |
| Create a cardholder | POST | `/v1/issuing/cardholders` | [`V1\Issuing\CardholdersApi::post()`](../src/Api/V1/Issuing/CardholdersApi.php#L43) |
| Retrieve a cardholder | GET | `/v1/issuing/cardholders/{cardholder}` | [`V1\Issuing\CardholdersApi::getByCardholder()`](../src/Api/V1/Issuing/CardholdersApi.php#L67) |
| Update a cardholder | POST | `/v1/issuing/cardholders/{cardholder}` | [`V1\Issuing\CardholdersApi::postByCardholder()`](../src/Api/V1/Issuing/CardholdersApi.php#L92) |
| List all cards | GET | `/v1/issuing/cards` | [`V1\Issuing\CardsApi::get()`](../src/Api/V1/Issuing/CardsApi.php#L20) |
| Create a card | POST | `/v1/issuing/cards` | [`V1\Issuing\CardsApi::post()`](../src/Api/V1/Issuing/CardsApi.php#L43) |
| Retrieve a card | GET | `/v1/issuing/cards/{card}` | [`V1\Issuing\CardsApi::getByCard()`](../src/Api/V1/Issuing/CardsApi.php#L67) |
| Update a card | POST | `/v1/issuing/cards/{card}` | [`V1\Issuing\CardsApi::postByCard()`](../src/Api/V1/Issuing/CardsApi.php#L92) |
| List all disputes | GET | `/v1/issuing/disputes` | [`V1\Issuing\DisputesApi::get()`](../src/Api/V1/Issuing/DisputesApi.php#L20) |
| Create a dispute | POST | `/v1/issuing/disputes` | [`V1\Issuing\DisputesApi::post()`](../src/Api/V1/Issuing/DisputesApi.php#L43) |
| Retrieve a dispute | GET | `/v1/issuing/disputes/{dispute}` | [`V1\Issuing\DisputesApi::getByDispute()`](../src/Api/V1/Issuing/DisputesApi.php#L67) |
| Update a dispute | POST | `/v1/issuing/disputes/{dispute}` | [`V1\Issuing\DisputesApi::postByDispute()`](../src/Api/V1/Issuing/DisputesApi.php#L92) |
| Submit a dispute | POST | `/v1/issuing/disputes/{dispute}/submit` | [`V1\Issuing\Disputes\ByDispute\SubmitApi::postByDispute()`](../src/Api/V1/Issuing/Disputes/ByDispute/SubmitApi.php#L16) |
| List all personalization designs | GET | `/v1/issuing/personalization_designs` | [`V1\Issuing\PersonalizationDesignsApi::get()`](../src/Api/V1/Issuing/PersonalizationDesignsApi.php#L20) |
| Create a personalization design | POST | `/v1/issuing/personalization_designs` | [`V1\Issuing\PersonalizationDesignsApi::post()`](../src/Api/V1/Issuing/PersonalizationDesignsApi.php#L43) |
| Retrieve a personalization design | GET | `/v1/issuing/personalization_designs/{personalization_design}` | [`V1\Issuing\PersonalizationDesignsApi::getByPersonalizationDesign()`](../src/Api/V1/Issuing/PersonalizationDesignsApi.php#L67) |
| Update a personalization design | POST | `/v1/issuing/personalization_designs/{personalization_design}` | [`V1\Issuing\PersonalizationDesignsApi::postByPersonalizationDesign()`](../src/Api/V1/Issuing/PersonalizationDesignsApi.php#L92) |
| List all physical bundles | GET | `/v1/issuing/physical_bundles` | [`V1\Issuing\PhysicalBundlesApi::get()`](../src/Api/V1/Issuing/PhysicalBundlesApi.php#L18) |
| Retrieve a physical bundle | GET | `/v1/issuing/physical_bundles/{physical_bundle}` | [`V1\Issuing\PhysicalBundlesApi::getByPhysicalBundle()`](../src/Api/V1/Issuing/PhysicalBundlesApi.php#L41) |
| Retrieve a settlement | GET | `/v1/issuing/settlements/{settlement}` | [`V1\Issuing\SettlementsApi::getBySettlement()`](../src/Api/V1/Issuing/SettlementsApi.php#L17) |
| Update a settlement | POST | `/v1/issuing/settlements/{settlement}` | [`V1\Issuing\SettlementsApi::postBySettlement()`](../src/Api/V1/Issuing/SettlementsApi.php#L42) |
| List all issuing tokens for card | GET | `/v1/issuing/tokens` | [`V1\Issuing\TokensApi::get()`](../src/Api/V1/Issuing/TokensApi.php#L19) |
| Retrieve an issuing token | GET | `/v1/issuing/tokens/{token}` | [`V1\Issuing\TokensApi::getByToken()`](../src/Api/V1/Issuing/TokensApi.php#L42) |
| Update a token status | POST | `/v1/issuing/tokens/{token}` | [`V1\Issuing\TokensApi::postByToken()`](../src/Api/V1/Issuing/TokensApi.php#L67) |
| List all transactions | GET | `/v1/issuing/transactions` | [`V1\Issuing\TransactionsApi::get()`](../src/Api/V1/Issuing/TransactionsApi.php#L19) |
| Retrieve a transaction | GET | `/v1/issuing/transactions/{transaction}` | [`V1\Issuing\TransactionsApi::getByTransaction()`](../src/Api/V1/Issuing/TransactionsApi.php#L42) |
| Update a transaction | POST | `/v1/issuing/transactions/{transaction}` | [`V1\Issuing\TransactionsApi::postByTransaction()`](../src/Api/V1/Issuing/TransactionsApi.php#L67) |
| Create a Session | POST | `/v1/link_account_sessions` | [`V1\LinkAccountSessionsApi::post()`](../src/Api/V1/LinkAccountSessionsApi.php#L17) |
| Retrieve a Session | GET | `/v1/link_account_sessions/{session}` | [`V1\LinkAccountSessionsApi::getBySession()`](../src/Api/V1/LinkAccountSessionsApi.php#L41) |
| List Accounts | GET | `/v1/linked_accounts` | [`V1\LinkedAccountsApi::get()`](../src/Api/V1/LinkedAccountsApi.php#L18) |
| Retrieve an Account | GET | `/v1/linked_accounts/{account}` | [`V1\LinkedAccountsApi::getByAccount()`](../src/Api/V1/LinkedAccountsApi.php#L41) |
| Disconnect an Account | POST | `/v1/linked_accounts/{account}/disconnect` | [`V1\LinkedAccounts\ByAccount\DisconnectApi::postByAccount()`](../src/Api/V1/LinkedAccounts/ByAccount/DisconnectApi.php#L16) |
| List Account Owners | GET | `/v1/linked_accounts/{account}/owners` | [`V1\LinkedAccounts\ByAccount\OwnersApi::getByAccount()`](../src/Api/V1/LinkedAccounts/ByAccount/OwnersApi.php#L16) |
| Refresh Account data | POST | `/v1/linked_accounts/{account}/refresh` | [`V1\LinkedAccounts\ByAccount\RefreshApi::postByAccount()`](../src/Api/V1/LinkedAccounts/ByAccount/RefreshApi.php#L16) |
| Retrieve a Mandate | GET | `/v1/mandates/{mandate}` | [`V1\MandatesApi::getByMandate()`](../src/Api/V1/MandatesApi.php#L15) |
| List Payment Attempt Records | GET | `/v1/payment_attempt_records` | [`V1\PaymentAttemptRecordsApi::get()`](../src/Api/V1/PaymentAttemptRecordsApi.php#L17) |
| Retrieve a Payment Attempt Record | GET | `/v1/payment_attempt_records/{id}` | [`V1\PaymentAttemptRecordsApi::getById()`](../src/Api/V1/PaymentAttemptRecordsApi.php#L40) |
| List all PaymentIntents | GET | `/v1/payment_intents` | [`V1\PaymentIntentsApi::get()`](../src/Api/V1/PaymentIntentsApi.php#L19) |
| Create a PaymentIntent | POST | `/v1/payment_intents` | [`V1\PaymentIntentsApi::post()`](../src/Api/V1/PaymentIntentsApi.php#L42) |
| Search PaymentIntents | GET | `/v1/payment_intents/search` | [`V1\PaymentIntents\SearchApi::get()`](../src/Api/V1/PaymentIntents/SearchApi.php#L15) |
| Retrieve a PaymentIntent | GET | `/v1/payment_intents/{intent}` | [`V1\PaymentIntentsApi::getByIntent()`](../src/Api/V1/PaymentIntentsApi.php#L66) |
| Update a PaymentIntent | POST | `/v1/payment_intents/{intent}` | [`V1\PaymentIntentsApi::postByIntent()`](../src/Api/V1/PaymentIntentsApi.php#L91) |
| List all PaymentIntent LineItems | GET | `/v1/payment_intents/{intent}/amount_details_line_items` | [`V1\PaymentIntents\ByIntent\AmountDetailsLineItemsApi::getByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/AmountDetailsLineItemsApi.php#L16) |
| Reconcile a customer_balance PaymentIntent | POST | `/v1/payment_intents/{intent}/apply_customer_balance` | [`V1\PaymentIntents\ByIntent\ApplyCustomerBalanceApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/ApplyCustomerBalanceApi.php#L15) |
| Cancel a PaymentIntent | POST | `/v1/payment_intents/{intent}/cancel` | [`V1\PaymentIntents\ByIntent\CancelApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/CancelApi.php#L15) |
| Capture a PaymentIntent | POST | `/v1/payment_intents/{intent}/capture` | [`V1\PaymentIntents\ByIntent\CaptureApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/CaptureApi.php#L15) |
| Confirm a PaymentIntent | POST | `/v1/payment_intents/{intent}/confirm` | [`V1\PaymentIntents\ByIntent\ConfirmApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/ConfirmApi.php#L15) |
| Increment an authorization | POST | `/v1/payment_intents/{intent}/increment_authorization` | [`V1\PaymentIntents\ByIntent\IncrementAuthorizationApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/IncrementAuthorizationApi.php#L15) |
| Verify microdeposits on a PaymentIntent | POST | `/v1/payment_intents/{intent}/verify_microdeposits` | [`V1\PaymentIntents\ByIntent\VerifyMicrodepositsApi::postByIntent()`](../src/Api/V1/PaymentIntents/ByIntent/VerifyMicrodepositsApi.php#L15) |
| List all payment links | GET | `/v1/payment_links` | [`V1\PaymentLinksApi::get()`](../src/Api/V1/PaymentLinksApi.php#L19) |
| Create a payment link | POST | `/v1/payment_links` | [`V1\PaymentLinksApi::post()`](../src/Api/V1/PaymentLinksApi.php#L42) |
| Retrieve payment link | GET | `/v1/payment_links/{payment_link}` | [`V1\PaymentLinksApi::getByPaymentLink()`](../src/Api/V1/PaymentLinksApi.php#L66) |
| Update a payment link | POST | `/v1/payment_links/{payment_link}` | [`V1\PaymentLinksApi::postByPaymentLink()`](../src/Api/V1/PaymentLinksApi.php#L91) |
| Retrieve a payment link's line items | GET | `/v1/payment_links/{payment_link}/line_items` | [`V1\PaymentLinks\ByPaymentLink\LineItemsApi::getByPaymentLink()`](../src/Api/V1/PaymentLinks/ByPaymentLink/LineItemsApi.php#L16) |
| List payment method configurations | GET | `/v1/payment_method_configurations` | [`V1\PaymentMethodConfigurationsApi::get()`](../src/Api/V1/PaymentMethodConfigurationsApi.php#L19) |
| Create a payment method configuration | POST | `/v1/payment_method_configurations` | [`V1\PaymentMethodConfigurationsApi::post()`](../src/Api/V1/PaymentMethodConfigurationsApi.php#L42) |
| Retrieve payment method configuration | GET | `/v1/payment_method_configurations/{configuration}` | [`V1\PaymentMethodConfigurationsApi::getByConfiguration()`](../src/Api/V1/PaymentMethodConfigurationsApi.php#L66) |
| Update payment method configuration | POST | `/v1/payment_method_configurations/{configuration}` | [`V1\PaymentMethodConfigurationsApi::postByConfiguration()`](../src/Api/V1/PaymentMethodConfigurationsApi.php#L91) |
| List payment method domains | GET | `/v1/payment_method_domains` | [`V1\PaymentMethodDomainsApi::get()`](../src/Api/V1/PaymentMethodDomainsApi.php#L19) |
| Create a payment method domain | POST | `/v1/payment_method_domains` | [`V1\PaymentMethodDomainsApi::post()`](../src/Api/V1/PaymentMethodDomainsApi.php#L42) |
| Retrieve a payment method domain | GET | `/v1/payment_method_domains/{payment_method_domain}` | [`V1\PaymentMethodDomainsApi::getByPaymentMethodDomain()`](../src/Api/V1/PaymentMethodDomainsApi.php#L66) |
| Update a payment method domain | POST | `/v1/payment_method_domains/{payment_method_domain}` | [`V1\PaymentMethodDomainsApi::postByPaymentMethodDomain()`](../src/Api/V1/PaymentMethodDomainsApi.php#L91) |
| Validate an existing payment method domain | POST | `/v1/payment_method_domains/{payment_method_domain}/validate` | [`V1\PaymentMethodDomains\ByPaymentMethodDomain\ValidateApi::postByPaymentMethodDomain()`](../src/Api/V1/PaymentMethodDomains/ByPaymentMethodDomain/ValidateApi.php#L15) |
| List PaymentMethods | GET | `/v1/payment_methods` | [`V1\PaymentMethodsApi::get()`](../src/Api/V1/PaymentMethodsApi.php#L19) |
| Create a PaymentMethod | POST | `/v1/payment_methods` | [`V1\PaymentMethodsApi::post()`](../src/Api/V1/PaymentMethodsApi.php#L42) |
| Retrieve a PaymentMethod | GET | `/v1/payment_methods/{payment_method}` | [`V1\PaymentMethodsApi::getByPaymentMethod()`](../src/Api/V1/PaymentMethodsApi.php#L66) |
| Update a PaymentMethod | POST | `/v1/payment_methods/{payment_method}` | [`V1\PaymentMethodsApi::postByPaymentMethod()`](../src/Api/V1/PaymentMethodsApi.php#L91) |
| Attach a PaymentMethod to a Customer | POST | `/v1/payment_methods/{payment_method}/attach` | [`V1\PaymentMethods\ByPaymentMethod\AttachApi::postByPaymentMethod()`](../src/Api/V1/PaymentMethods/ByPaymentMethod/AttachApi.php#L15) |
| Detach a PaymentMethod from a Customer | POST | `/v1/payment_methods/{payment_method}/detach` | [`V1\PaymentMethods\ByPaymentMethod\DetachApi::postByPaymentMethod()`](../src/Api/V1/PaymentMethods/ByPaymentMethod/DetachApi.php#L15) |
| List Payment Records | GET | `/v1/payment_records` | [`V1\PaymentRecordsApi::get()`](../src/Api/V1/PaymentRecordsApi.php#L17) |
| Report a payment | POST | `/v1/payment_records/report_payment` | [`V1\PaymentRecords\ReportPaymentApi::post()`](../src/Api/V1/PaymentRecords/ReportPaymentApi.php#L14) |
| Retrieve a Payment Record | GET | `/v1/payment_records/{id}` | [`V1\PaymentRecordsApi::getById()`](../src/Api/V1/PaymentRecordsApi.php#L40) |
| Report a payment attempt | POST | `/v1/payment_records/{id}/report_payment_attempt` | [`V1\PaymentRecords\ById\ReportPaymentAttemptApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportPaymentAttemptApi.php#L15) |
| Report payment attempt canceled | POST | `/v1/payment_records/{id}/report_payment_attempt_canceled` | [`V1\PaymentRecords\ById\ReportPaymentAttemptCanceledApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportPaymentAttemptCanceledApi.php#L15) |
| Report payment attempt failed | POST | `/v1/payment_records/{id}/report_payment_attempt_failed` | [`V1\PaymentRecords\ById\ReportPaymentAttemptFailedApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportPaymentAttemptFailedApi.php#L15) |
| Report payment attempt guaranteed | POST | `/v1/payment_records/{id}/report_payment_attempt_guaranteed` | [`V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteedApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportPaymentAttemptGuaranteedApi.php#L15) |
| Report payment attempt informational | POST | `/v1/payment_records/{id}/report_payment_attempt_informational` | [`V1\PaymentRecords\ById\ReportPaymentAttemptInformationalApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportPaymentAttemptInformationalApi.php#L15) |
| Report a refund | POST | `/v1/payment_records/{id}/report_refund` | [`V1\PaymentRecords\ById\ReportRefundApi::postById()`](../src/Api/V1/PaymentRecords/ById/ReportRefundApi.php#L15) |
| List all payouts | GET | `/v1/payouts` | [`V1\PayoutsApi::get()`](../src/Api/V1/PayoutsApi.php#L19) |
| Create a payout | POST | `/v1/payouts` | [`V1\PayoutsApi::post()`](../src/Api/V1/PayoutsApi.php#L42) |
| Retrieve a payout | GET | `/v1/payouts/{payout}` | [`V1\PayoutsApi::getByPayout()`](../src/Api/V1/PayoutsApi.php#L66) |
| Update a payout | POST | `/v1/payouts/{payout}` | [`V1\PayoutsApi::postByPayout()`](../src/Api/V1/PayoutsApi.php#L91) |
| Cancel a payout | POST | `/v1/payouts/{payout}/cancel` | [`V1\Payouts\ByPayout\CancelApi::postByPayout()`](../src/Api/V1/Payouts/ByPayout/CancelApi.php#L15) |
| Reverse a payout | POST | `/v1/payouts/{payout}/reverse` | [`V1\Payouts\ByPayout\ReverseApi::postByPayout()`](../src/Api/V1/Payouts/ByPayout/ReverseApi.php#L15) |
| List all plans | GET | `/v1/plans` | [`V1\PlansApi::get()`](../src/Api/V1/PlansApi.php#L19) |
| Create a plan | POST | `/v1/plans` | [`V1\PlansApi::post()`](../src/Api/V1/PlansApi.php#L42) |
| Delete a plan | DELETE | `/v1/plans/{plan}` | [`V1\PlansApi::deleteByPlan()`](../src/Api/V1/PlansApi.php#L66) |
| Retrieve a plan | GET | `/v1/plans/{plan}` | [`V1\PlansApi::getByPlan()`](../src/Api/V1/PlansApi.php#L89) |
| Update a plan | POST | `/v1/plans/{plan}` | [`V1\PlansApi::postByPlan()`](../src/Api/V1/PlansApi.php#L114) |
| List all prices | GET | `/v1/prices` | [`V1\PricesApi::get()`](../src/Api/V1/PricesApi.php#L19) |
| Create a price | POST | `/v1/prices` | [`V1\PricesApi::post()`](../src/Api/V1/PricesApi.php#L42) |
| Search prices | GET | `/v1/prices/search` | [`V1\Prices\SearchApi::get()`](../src/Api/V1/Prices/SearchApi.php#L15) |
| Retrieve a price | GET | `/v1/prices/{price}` | [`V1\PricesApi::getByPrice()`](../src/Api/V1/PricesApi.php#L66) |
| Update a price | POST | `/v1/prices/{price}` | [`V1\PricesApi::postByPrice()`](../src/Api/V1/PricesApi.php#L91) |
| List trial offers | GET | `/v1/product_catalog/trial_offers` | [`V1\ProductCatalog\TrialOffersApi::get()`](../src/Api/V1/ProductCatalog/TrialOffersApi.php#L20) |
| Create a trial offer | POST | `/v1/product_catalog/trial_offers` | [`V1\ProductCatalog\TrialOffersApi::post()`](../src/Api/V1/ProductCatalog/TrialOffersApi.php#L43) |
| Retrieve a trial offer | GET | `/v1/product_catalog/trial_offers/{id}` | [`V1\ProductCatalog\TrialOffersApi::getById()`](../src/Api/V1/ProductCatalog/TrialOffersApi.php#L67) |
| Update a trial offer | POST | `/v1/product_catalog/trial_offers/{id}` | [`V1\ProductCatalog\TrialOffersApi::postById()`](../src/Api/V1/ProductCatalog/TrialOffersApi.php#L92) |
| List all products | GET | `/v1/products` | [`V1\ProductsApi::get()`](../src/Api/V1/ProductsApi.php#L19) |
| Create a product | POST | `/v1/products` | [`V1\ProductsApi::post()`](../src/Api/V1/ProductsApi.php#L42) |
| Search products | GET | `/v1/products/search` | [`V1\Products\SearchApi::get()`](../src/Api/V1/Products/SearchApi.php#L15) |
| Delete a product | DELETE | `/v1/products/{id}` | [`V1\ProductsApi::deleteById()`](../src/Api/V1/ProductsApi.php#L66) |
| Retrieve a product | GET | `/v1/products/{id}` | [`V1\ProductsApi::getById()`](../src/Api/V1/ProductsApi.php#L89) |
| Update a product | POST | `/v1/products/{id}` | [`V1\ProductsApi::postById()`](../src/Api/V1/ProductsApi.php#L114) |
| List all features attached to a product | GET | `/v1/products/{product}/features` | [`V1\Products\ByProduct\FeaturesApi::getByProduct()`](../src/Api/V1/Products/ByProduct/FeaturesApi.php#L19) |
| Attach a feature to a product | POST | `/v1/products/{product}/features` | [`V1\Products\ByProduct\FeaturesApi::postByProduct()`](../src/Api/V1/Products/ByProduct/FeaturesApi.php#L44) |
| Remove a feature from a product | DELETE | `/v1/products/{product}/features/{id}` | [`V1\Products\ByProduct\FeaturesApi::deleteByProductAndId()`](../src/Api/V1/Products/ByProduct/FeaturesApi.php#L70) |
| Retrieve a product_feature | GET | `/v1/products/{product}/features/{id}` | [`V1\Products\ByProduct\FeaturesApi::getByProductAndId()`](../src/Api/V1/Products/ByProduct/FeaturesApi.php#L93) |
| List all promotion codes | GET | `/v1/promotion_codes` | [`V1\PromotionCodesApi::get()`](../src/Api/V1/PromotionCodesApi.php#L19) |
| Create a promotion code | POST | `/v1/promotion_codes` | [`V1\PromotionCodesApi::post()`](../src/Api/V1/PromotionCodesApi.php#L42) |
| Retrieve a promotion code | GET | `/v1/promotion_codes/{promotion_code}` | [`V1\PromotionCodesApi::getByPromotionCode()`](../src/Api/V1/PromotionCodesApi.php#L66) |
| Update a promotion code | POST | `/v1/promotion_codes/{promotion_code}` | [`V1\PromotionCodesApi::postByPromotionCode()`](../src/Api/V1/PromotionCodesApi.php#L91) |
| List all quotes | GET | `/v1/quotes` | [`V1\QuotesApi::get()`](../src/Api/V1/QuotesApi.php#L19) |
| Create a quote | POST | `/v1/quotes` | [`V1\QuotesApi::post()`](../src/Api/V1/QuotesApi.php#L42) |
| Retrieve a quote | GET | `/v1/quotes/{quote}` | [`V1\QuotesApi::getByQuote()`](../src/Api/V1/QuotesApi.php#L66) |
| Update a quote | POST | `/v1/quotes/{quote}` | [`V1\QuotesApi::postByQuote()`](../src/Api/V1/QuotesApi.php#L91) |
| Accept a quote | POST | `/v1/quotes/{quote}/accept` | [`V1\Quotes\ByQuote\AcceptApi::postByQuote()`](../src/Api/V1/Quotes/ByQuote/AcceptApi.php#L15) |
| Cancel a quote | POST | `/v1/quotes/{quote}/cancel` | [`V1\Quotes\ByQuote\CancelApi::postByQuote()`](../src/Api/V1/Quotes/ByQuote/CancelApi.php#L15) |
| Retrieve a quote's upfront line items | GET | `/v1/quotes/{quote}/computed_upfront_line_items` | [`V1\Quotes\ByQuote\ComputedUpfrontLineItemsApi::getByQuote()`](../src/Api/V1/Quotes/ByQuote/ComputedUpfrontLineItemsApi.php#L16) |
| Finalize a quote | POST | `/v1/quotes/{quote}/finalize` | [`V1\Quotes\ByQuote\FinalizeApi::postByQuote()`](../src/Api/V1/Quotes/ByQuote/FinalizeApi.php#L15) |
| Retrieve a quote's line items | GET | `/v1/quotes/{quote}/line_items` | [`V1\Quotes\ByQuote\LineItemsApi::getByQuote()`](../src/Api/V1/Quotes/ByQuote/LineItemsApi.php#L16) |
| Download quote PDF | GET | `/v1/quotes/{quote}/pdf` | [`V1\Quotes\ByQuote\PdfApi::getByQuote()`](../src/Api/V1/Quotes/ByQuote/PdfApi.php#L16) |
| List all early fraud warnings | GET | `/v1/radar/early_fraud_warnings` | [`V1\Radar\EarlyFraudWarningsApi::get()`](../src/Api/V1/Radar/EarlyFraudWarningsApi.php#L18) |
| Retrieve an early fraud warning | GET | `/v1/radar/early_fraud_warnings/{early_fraud_warning}` | [`V1\Radar\EarlyFraudWarningsApi::getByEarlyFraudWarning()`](../src/Api/V1/Radar/EarlyFraudWarningsApi.php#L41) |
| Create a Payment Evaluation | POST | `/v1/radar/payment_evaluations` | [`V1\Radar\PaymentEvaluationsApi::post()`](../src/Api/V1/Radar/PaymentEvaluationsApi.php#L15) |
| List all value list items | GET | `/v1/radar/value_list_items` | [`V1\Radar\ValueListItemsApi::get()`](../src/Api/V1/Radar/ValueListItemsApi.php#L20) |
| Create a value list item | POST | `/v1/radar/value_list_items` | [`V1\Radar\ValueListItemsApi::post()`](../src/Api/V1/Radar/ValueListItemsApi.php#L43) |
| Delete a value list item | DELETE | `/v1/radar/value_list_items/{item}` | [`V1\Radar\ValueListItemsApi::deleteByItem()`](../src/Api/V1/Radar/ValueListItemsApi.php#L67) |
| Retrieve a value list item | GET | `/v1/radar/value_list_items/{item}` | [`V1\Radar\ValueListItemsApi::getByItem()`](../src/Api/V1/Radar/ValueListItemsApi.php#L90) |
| List all value lists | GET | `/v1/radar/value_lists` | [`V1\Radar\ValueListsApi::get()`](../src/Api/V1/Radar/ValueListsApi.php#L21) |
| Create a value list | POST | `/v1/radar/value_lists` | [`V1\Radar\ValueListsApi::post()`](../src/Api/V1/Radar/ValueListsApi.php#L44) |
| Delete a value list | DELETE | `/v1/radar/value_lists/{value_list}` | [`V1\Radar\ValueListsApi::deleteByValueList()`](../src/Api/V1/Radar/ValueListsApi.php#L68) |
| Retrieve a value list | GET | `/v1/radar/value_lists/{value_list}` | [`V1\Radar\ValueListsApi::getByValueList()`](../src/Api/V1/Radar/ValueListsApi.php#L91) |
| Update a value list | POST | `/v1/radar/value_lists/{value_list}` | [`V1\Radar\ValueListsApi::postByValueList()`](../src/Api/V1/Radar/ValueListsApi.php#L116) |
| List all refunds | GET | `/v1/refunds` | [`V1\RefundsApi::get()`](../src/Api/V1/RefundsApi.php#L19) |
| Create a refund | POST | `/v1/refunds` | [`V1\RefundsApi::post()`](../src/Api/V1/RefundsApi.php#L42) |
| Retrieve a refund | GET | `/v1/refunds/{refund}` | [`V1\RefundsApi::getByRefund()`](../src/Api/V1/RefundsApi.php#L66) |
| Update a refund | POST | `/v1/refunds/{refund}` | [`V1\RefundsApi::postByRefund()`](../src/Api/V1/RefundsApi.php#L91) |
| Cancel a refund | POST | `/v1/refunds/{refund}/cancel` | [`V1\Refunds\ByRefund\CancelApi::postByRefund()`](../src/Api/V1/Refunds/ByRefund/CancelApi.php#L15) |
| List all Report Runs | GET | `/v1/reporting/report_runs` | [`V1\Reporting\ReportRunsApi::get()`](../src/Api/V1/Reporting/ReportRunsApi.php#L19) |
| Create a Report Run | POST | `/v1/reporting/report_runs` | [`V1\Reporting\ReportRunsApi::post()`](../src/Api/V1/Reporting/ReportRunsApi.php#L42) |
| Retrieve a Report Run | GET | `/v1/reporting/report_runs/{report_run}` | [`V1\Reporting\ReportRunsApi::getByReportRun()`](../src/Api/V1/Reporting/ReportRunsApi.php#L66) |
| List all Report Types | GET | `/v1/reporting/report_types` | [`V1\Reporting\ReportTypesApi::get()`](../src/Api/V1/Reporting/ReportTypesApi.php#L18) |
| Retrieve a Report Type | GET | `/v1/reporting/report_types/{report_type}` | [`V1\Reporting\ReportTypesApi::getByReportType()`](../src/Api/V1/Reporting/ReportTypesApi.php#L41) |
| List all open reviews | GET | `/v1/reviews` | [`V1\ReviewsApi::get()`](../src/Api/V1/ReviewsApi.php#L17) |
| Retrieve a review | GET | `/v1/reviews/{review}` | [`V1\ReviewsApi::getByReview()`](../src/Api/V1/ReviewsApi.php#L40) |
| Approve a review | POST | `/v1/reviews/{review}/approve` | [`V1\Reviews\ByReview\ApproveApi::postByReview()`](../src/Api/V1/Reviews/ByReview/ApproveApi.php#L15) |
| List all SetupAttempts | GET | `/v1/setup_attempts` | [`V1\SetupAttemptsApi::get()`](../src/Api/V1/SetupAttemptsApi.php#L15) |
| List all SetupIntents | GET | `/v1/setup_intents` | [`V1\SetupIntentsApi::get()`](../src/Api/V1/SetupIntentsApi.php#L19) |
| Create a SetupIntent | POST | `/v1/setup_intents` | [`V1\SetupIntentsApi::post()`](../src/Api/V1/SetupIntentsApi.php#L42) |
| Retrieve a SetupIntent | GET | `/v1/setup_intents/{intent}` | [`V1\SetupIntentsApi::getByIntent()`](../src/Api/V1/SetupIntentsApi.php#L66) |
| Update a SetupIntent | POST | `/v1/setup_intents/{intent}` | [`V1\SetupIntentsApi::postByIntent()`](../src/Api/V1/SetupIntentsApi.php#L91) |
| Cancel a SetupIntent | POST | `/v1/setup_intents/{intent}/cancel` | [`V1\SetupIntents\ByIntent\CancelApi::postByIntent()`](../src/Api/V1/SetupIntents/ByIntent/CancelApi.php#L15) |
| Confirm a SetupIntent | POST | `/v1/setup_intents/{intent}/confirm` | [`V1\SetupIntents\ByIntent\ConfirmApi::postByIntent()`](../src/Api/V1/SetupIntents/ByIntent/ConfirmApi.php#L15) |
| Verify microdeposits on a SetupIntent | POST | `/v1/setup_intents/{intent}/verify_microdeposits` | [`V1\SetupIntents\ByIntent\VerifyMicrodepositsApi::postByIntent()`](../src/Api/V1/SetupIntents/ByIntent/VerifyMicrodepositsApi.php#L15) |
| List all shipping rates | GET | `/v1/shipping_rates` | [`V1\ShippingRatesApi::get()`](../src/Api/V1/ShippingRatesApi.php#L19) |
| Create a shipping rate | POST | `/v1/shipping_rates` | [`V1\ShippingRatesApi::post()`](../src/Api/V1/ShippingRatesApi.php#L42) |
| Retrieve a shipping rate | GET | `/v1/shipping_rates/{shipping_rate_token}` | [`V1\ShippingRatesApi::getByShippingRateToken()`](../src/Api/V1/ShippingRatesApi.php#L66) |
| Update a shipping rate | POST | `/v1/shipping_rates/{shipping_rate_token}` | [`V1\ShippingRatesApi::postByShippingRateToken()`](../src/Api/V1/ShippingRatesApi.php#L91) |
| Update an existing Sigma Query | POST | `/v1/sigma/saved_queries/{id}` | [`V1\Sigma\SavedQueriesApi::postById()`](../src/Api/V1/Sigma/SavedQueriesApi.php#L16) |
| List all scheduled query runs | GET | `/v1/sigma/scheduled_query_runs` | [`V1\Sigma\ScheduledQueryRunsApi::get()`](../src/Api/V1/Sigma/ScheduledQueryRunsApi.php#L17) |
| Retrieve a scheduled query run | GET | `/v1/sigma/scheduled_query_runs/{scheduled_query_run}` | [`V1\Sigma\ScheduledQueryRunsApi::getByScheduledQueryRun()`](../src/Api/V1/Sigma/ScheduledQueryRunsApi.php#L40) |
| Create a source | POST | `/v1/sources` | [`V1\SourcesApi::post()`](../src/Api/V1/SourcesApi.php#L17) |
| Retrieve a source | GET | `/v1/sources/{source}` | [`V1\SourcesApi::getBySource()`](../src/Api/V1/SourcesApi.php#L41) |
| Update a source | POST | `/v1/sources/{source}` | [`V1\SourcesApi::postBySource()`](../src/Api/V1/SourcesApi.php#L66) |
| Retrieve a Source MandateNotification | GET | `/v1/sources/{source}/mandate_notifications/{mandate_notification}` | [`V1\Sources\BySource\MandateNotificationsApi::getBySourceAndMandateNotification()`](../src/Api/V1/Sources/BySource/MandateNotificationsApi.php#L15) |
| List source transactions for a given source. | GET | `/v1/sources/{source}/source_transactions` | [`V1\Sources\BySource\SourceTransactionsApi::getBySource()`](../src/Api/V1/Sources/BySource/SourceTransactionsApi.php#L18) |
| Retrieve a source transaction | GET | `/v1/sources/{source}/source_transactions/{source_transaction}` | [`V1\Sources\BySource\SourceTransactionsApi::getBySourceAndSourceTransaction()`](../src/Api/V1/Sources/BySource/SourceTransactionsApi.php#L43) |
| Verify a given source. | POST | `/v1/sources/{source}/verify` | [`V1\Sources\BySource\VerifyApi::postBySource()`](../src/Api/V1/Sources/BySource/VerifyApi.php#L15) |
| List all subscription items | GET | `/v1/subscription_items` | [`V1\SubscriptionItemsApi::get()`](../src/Api/V1/SubscriptionItemsApi.php#L19) |
| Create a subscription item | POST | `/v1/subscription_items` | [`V1\SubscriptionItemsApi::post()`](../src/Api/V1/SubscriptionItemsApi.php#L42) |
| Delete a subscription item | DELETE | `/v1/subscription_items/{item}` | [`V1\SubscriptionItemsApi::deleteByItem()`](../src/Api/V1/SubscriptionItemsApi.php#L66) |
| Retrieve a subscription item | GET | `/v1/subscription_items/{item}` | [`V1\SubscriptionItemsApi::getByItem()`](../src/Api/V1/SubscriptionItemsApi.php#L92) |
| Update a subscription item | POST | `/v1/subscription_items/{item}` | [`V1\SubscriptionItemsApi::postByItem()`](../src/Api/V1/SubscriptionItemsApi.php#L117) |
| List all schedules | GET | `/v1/subscription_schedules` | [`V1\SubscriptionSchedulesApi::get()`](../src/Api/V1/SubscriptionSchedulesApi.php#L19) |
| Create a schedule | POST | `/v1/subscription_schedules` | [`V1\SubscriptionSchedulesApi::post()`](../src/Api/V1/SubscriptionSchedulesApi.php#L42) |
| Retrieve a schedule | GET | `/v1/subscription_schedules/{schedule}` | [`V1\SubscriptionSchedulesApi::getBySchedule()`](../src/Api/V1/SubscriptionSchedulesApi.php#L66) |
| Update a schedule | POST | `/v1/subscription_schedules/{schedule}` | [`V1\SubscriptionSchedulesApi::postBySchedule()`](../src/Api/V1/SubscriptionSchedulesApi.php#L91) |
| Cancel a schedule | POST | `/v1/subscription_schedules/{schedule}/cancel` | [`V1\SubscriptionSchedules\BySchedule\CancelApi::postBySchedule()`](../src/Api/V1/SubscriptionSchedules/BySchedule/CancelApi.php#L15) |
| Release a schedule | POST | `/v1/subscription_schedules/{schedule}/release` | [`V1\SubscriptionSchedules\BySchedule\ReleaseApi::postBySchedule()`](../src/Api/V1/SubscriptionSchedules/BySchedule/ReleaseApi.php#L15) |
| List subscriptions | GET | `/v1/subscriptions` | [`V1\SubscriptionsApi::get()`](../src/Api/V1/SubscriptionsApi.php#L19) |
| Create a subscription | POST | `/v1/subscriptions` | [`V1\SubscriptionsApi::post()`](../src/Api/V1/SubscriptionsApi.php#L42) |
| Search subscriptions | GET | `/v1/subscriptions/search` | [`V1\Subscriptions\SearchApi::get()`](../src/Api/V1/Subscriptions/SearchApi.php#L15) |
| Cancel a subscription | DELETE | `/v1/subscriptions/{subscription_exposed_id}` | [`V1\SubscriptionsApi::deleteBySubscriptionExposedId()`](../src/Api/V1/SubscriptionsApi.php#L66) |
| Retrieve a subscription | GET | `/v1/subscriptions/{subscription_exposed_id}` | [`V1\SubscriptionsApi::getBySubscriptionExposedId()`](../src/Api/V1/SubscriptionsApi.php#L92) |
| Update a subscription | POST | `/v1/subscriptions/{subscription_exposed_id}` | [`V1\SubscriptionsApi::postBySubscriptionExposedId()`](../src/Api/V1/SubscriptionsApi.php#L117) |
| Delete a subscription discount | DELETE | `/v1/subscriptions/{subscription_exposed_id}/discount` | [`V1\Subscriptions\BySubscriptionExposedId\DiscountApi::deleteBySubscriptionExposedId()`](../src/Api/V1/Subscriptions/BySubscriptionExposedId/DiscountApi.php#L14) |
| Migrate a subscription | POST | `/v1/subscriptions/{subscription}/migrate` | [`V1\Subscriptions\BySubscription\MigrateApi::postBySubscription()`](../src/Api/V1/Subscriptions/BySubscription/MigrateApi.php#L15) |
| Pause a subscription | POST | `/v1/subscriptions/{subscription}/pause` | [`V1\Subscriptions\BySubscription\PauseApi::postBySubscription()`](../src/Api/V1/Subscriptions/BySubscription/PauseApi.php#L15) |
| Resume a subscription | POST | `/v1/subscriptions/{subscription}/resume` | [`V1\Subscriptions\BySubscription\ResumeApi::postBySubscription()`](../src/Api/V1/Subscriptions/BySubscription/ResumeApi.php#L15) |
| Find a Tax Association | GET | `/v1/tax/associations/find` | [`V1\Tax\Associations\FindApi::get()`](../src/Api/V1/Tax/Associations/FindApi.php#L15) |
| Create a Calculation | POST | `/v1/tax/calculations` | [`V1\Tax\CalculationsApi::post()`](../src/Api/V1/Tax/CalculationsApi.php#L17) |
| Retrieve a Calculation | GET | `/v1/tax/calculations/{calculation}` | [`V1\Tax\CalculationsApi::getByCalculation()`](../src/Api/V1/Tax/CalculationsApi.php#L41) |
| Retrieve a Calculation's line items | GET | `/v1/tax/calculations/{calculation}/line_items` | [`V1\Tax\Calculations\ByCalculation\LineItemsApi::getByCalculation()`](../src/Api/V1/Tax/Calculations/ByCalculation/LineItemsApi.php#L16) |
| List tax locations | GET | `/v1/tax/locations` | [`V1\Tax\LocationsApi::get()`](../src/Api/V1/Tax/LocationsApi.php#L19) |
| Create a tax location | POST | `/v1/tax/locations` | [`V1\Tax\LocationsApi::post()`](../src/Api/V1/Tax/LocationsApi.php#L42) |
| Retrieve a tax location | GET | `/v1/tax/locations/{location}` | [`V1\Tax\LocationsApi::getByLocation()`](../src/Api/V1/Tax/LocationsApi.php#L66) |
| List registrations | GET | `/v1/tax/registrations` | [`V1\Tax\RegistrationsApi::get()`](../src/Api/V1/Tax/RegistrationsApi.php#L20) |
| Create a registration | POST | `/v1/tax/registrations` | [`V1\Tax\RegistrationsApi::post()`](../src/Api/V1/Tax/RegistrationsApi.php#L43) |
| Retrieve a registration | GET | `/v1/tax/registrations/{id}` | [`V1\Tax\RegistrationsApi::getById()`](../src/Api/V1/Tax/RegistrationsApi.php#L67) |
| Update a registration | POST | `/v1/tax/registrations/{id}` | [`V1\Tax\RegistrationsApi::postById()`](../src/Api/V1/Tax/RegistrationsApi.php#L92) |
| Retrieve settings | GET | `/v1/tax/settings` | [`V1\Tax\SettingsApi::get()`](../src/Api/V1/Tax/SettingsApi.php#L16) |
| Update settings | POST | `/v1/tax/settings` | [`V1\Tax\SettingsApi::post()`](../src/Api/V1/Tax/SettingsApi.php#L39) |
| Create a Transaction from a Calculation | POST | `/v1/tax/transactions/create_from_calculation` | [`V1\Tax\Transactions\CreateFromCalculationApi::post()`](../src/Api/V1/Tax/Transactions/CreateFromCalculationApi.php#L15) |
| Create a reversal Transaction | POST | `/v1/tax/transactions/create_reversal` | [`V1\Tax\Transactions\CreateReversalApi::post()`](../src/Api/V1/Tax/Transactions/CreateReversalApi.php#L15) |
| Retrieve a Transaction | GET | `/v1/tax/transactions/{transaction}` | [`V1\Tax\TransactionsApi::getByTransaction()`](../src/Api/V1/Tax/TransactionsApi.php#L16) |
| Retrieve a Transaction's line items | GET | `/v1/tax/transactions/{transaction}/line_items` | [`V1\Tax\Transactions\ByTransaction\LineItemsApi::getByTransaction()`](../src/Api/V1/Tax/Transactions/ByTransaction/LineItemsApi.php#L16) |
| List all tax codes | GET | `/v1/tax_codes` | [`V1\TaxCodesApi::get()`](../src/Api/V1/TaxCodesApi.php#L17) |
| Retrieve a tax code | GET | `/v1/tax_codes/{id}` | [`V1\TaxCodesApi::getById()`](../src/Api/V1/TaxCodesApi.php#L40) |
| List all tax IDs | GET | `/v1/tax_ids` | [`V1\TaxIdsApi::get()`](../src/Api/V1/TaxIdsApi.php#L18) |
| Create a tax ID | POST | `/v1/tax_ids` | [`V1\TaxIdsApi::post()`](../src/Api/V1/TaxIdsApi.php#L41) |
| Delete a tax ID | DELETE | `/v1/tax_ids/{id}` | [`V1\TaxIdsApi::deleteById()`](../src/Api/V1/TaxIdsApi.php#L65) |
| Retrieve a tax ID | GET | `/v1/tax_ids/{id}` | [`V1\TaxIdsApi::getById()`](../src/Api/V1/TaxIdsApi.php#L88) |
| List all tax rates | GET | `/v1/tax_rates` | [`V1\TaxRatesApi::get()`](../src/Api/V1/TaxRatesApi.php#L19) |
| Create a tax rate | POST | `/v1/tax_rates` | [`V1\TaxRatesApi::post()`](../src/Api/V1/TaxRatesApi.php#L42) |
| Retrieve a tax rate | GET | `/v1/tax_rates/{tax_rate}` | [`V1\TaxRatesApi::getByTaxRate()`](../src/Api/V1/TaxRatesApi.php#L66) |
| Update a tax rate | POST | `/v1/tax_rates/{tax_rate}` | [`V1\TaxRatesApi::postByTaxRate()`](../src/Api/V1/TaxRatesApi.php#L91) |
| List all Configurations | GET | `/v1/terminal/configurations` | [`V1\Terminal\ConfigurationsApi::get()`](../src/Api/V1/Terminal/ConfigurationsApi.php#L22) |
| Create a Configuration | POST | `/v1/terminal/configurations` | [`V1\Terminal\ConfigurationsApi::post()`](../src/Api/V1/Terminal/ConfigurationsApi.php#L45) |
| Delete a Configuration | DELETE | `/v1/terminal/configurations/{configuration}` | [`V1\Terminal\ConfigurationsApi::deleteByConfiguration()`](../src/Api/V1/Terminal/ConfigurationsApi.php#L69) |
| Retrieve a Configuration | GET | `/v1/terminal/configurations/{configuration}` | [`V1\Terminal\ConfigurationsApi::getByConfiguration()`](../src/Api/V1/Terminal/ConfigurationsApi.php#L92) |
| Update a Configuration | POST | `/v1/terminal/configurations/{configuration}` | [`V1\Terminal\ConfigurationsApi::postByConfiguration()`](../src/Api/V1/Terminal/ConfigurationsApi.php#L117) |
| Create a Connection Token | POST | `/v1/terminal/connection_tokens` | [`V1\Terminal\ConnectionTokensApi::post()`](../src/Api/V1/Terminal/ConnectionTokensApi.php#L15) |
| List all Locations | GET | `/v1/terminal/locations` | [`V1\Terminal\LocationsApi::get()`](../src/Api/V1/Terminal/LocationsApi.php#L22) |
| Create a Location | POST | `/v1/terminal/locations` | [`V1\Terminal\LocationsApi::post()`](../src/Api/V1/Terminal/LocationsApi.php#L45) |
| Delete a Location | DELETE | `/v1/terminal/locations/{location}` | [`V1\Terminal\LocationsApi::deleteByLocation()`](../src/Api/V1/Terminal/LocationsApi.php#L69) |
| Retrieve a Location | GET | `/v1/terminal/locations/{location}` | [`V1\Terminal\LocationsApi::getByLocation()`](../src/Api/V1/Terminal/LocationsApi.php#L92) |
| Update a Location | POST | `/v1/terminal/locations/{location}` | [`V1\Terminal\LocationsApi::postByLocation()`](../src/Api/V1/Terminal/LocationsApi.php#L117) |
| Create an Onboarding Link | POST | `/v1/terminal/onboarding_links` | [`V1\Terminal\OnboardingLinksApi::post()`](../src/Api/V1/Terminal/OnboardingLinksApi.php#L15) |
| List all Readers | GET | `/v1/terminal/readers` | [`V1\Terminal\ReadersApi::get()`](../src/Api/V1/Terminal/ReadersApi.php#L22) |
| Create a Reader | POST | `/v1/terminal/readers` | [`V1\Terminal\ReadersApi::post()`](../src/Api/V1/Terminal/ReadersApi.php#L45) |
| Delete a Reader | DELETE | `/v1/terminal/readers/{reader}` | [`V1\Terminal\ReadersApi::deleteByReader()`](../src/Api/V1/Terminal/ReadersApi.php#L69) |
| Retrieve a Reader | GET | `/v1/terminal/readers/{reader}` | [`V1\Terminal\ReadersApi::getByReader()`](../src/Api/V1/Terminal/ReadersApi.php#L92) |
| Update a Reader | POST | `/v1/terminal/readers/{reader}` | [`V1\Terminal\ReadersApi::postByReader()`](../src/Api/V1/Terminal/ReadersApi.php#L117) |
| Cancel the current reader action | POST | `/v1/terminal/readers/{reader}/cancel_action` | [`V1\Terminal\Readers\ByReader\CancelActionApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/CancelActionApi.php#L18) |
| Collect inputs using a Reader | POST | `/v1/terminal/readers/{reader}/collect_inputs` | [`V1\Terminal\Readers\ByReader\CollectInputsApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/CollectInputsApi.php#L16) |
| Hand off a PaymentIntent to a Reader and collect card details | POST | `/v1/terminal/readers/{reader}/collect_payment_method` | [`V1\Terminal\Readers\ByReader\CollectPaymentMethodApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/CollectPaymentMethodApi.php#L16) |
| Confirm a PaymentIntent on the Reader | POST | `/v1/terminal/readers/{reader}/confirm_payment_intent` | [`V1\Terminal\Readers\ByReader\ConfirmPaymentIntentApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/ConfirmPaymentIntentApi.php#L16) |
| Hand-off a PaymentIntent to a Reader | POST | `/v1/terminal/readers/{reader}/process_payment_intent` | [`V1\Terminal\Readers\ByReader\ProcessPaymentIntentApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/ProcessPaymentIntentApi.php#L16) |
| Hand-off a SetupIntent to a Reader | POST | `/v1/terminal/readers/{reader}/process_setup_intent` | [`V1\Terminal\Readers\ByReader\ProcessSetupIntentApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/ProcessSetupIntentApi.php#L16) |
| Refund a Charge or a PaymentIntent in-person | POST | `/v1/terminal/readers/{reader}/refund_payment` | [`V1\Terminal\Readers\ByReader\RefundPaymentApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/RefundPaymentApi.php#L16) |
| Set reader display | POST | `/v1/terminal/readers/{reader}/set_reader_display` | [`V1\Terminal\Readers\ByReader\SetReaderDisplayApi::postByReader()`](../src/Api/V1/Terminal/Readers/ByReader/SetReaderDisplayApi.php#L16) |
| Create a refund using a Terminal-supported device. | POST | `/v1/terminal/refunds` | [`V1\Terminal\RefundsApi::post()`](../src/Api/V1/Terminal/RefundsApi.php#L15) |
| Create a test Confirmation Token | POST | `/v1/test_helpers/confirmation_tokens` | [`V1\TestHelpers\ConfirmationTokensApi::post()`](../src/Api/V1/TestHelpers/ConfirmationTokensApi.php#L14) |
| Fund a test mode cash balance | POST | `/v1/test_helpers/customers/{customer}/fund_cash_balance` | [`V1\TestHelpers\Customers\ByCustomer\FundCashBalanceApi::postByCustomer()`](../src/Api/V1/TestHelpers/Customers/ByCustomer/FundCashBalanceApi.php#L15) |
| Create a test-mode authorization | POST | `/v1/test_helpers/issuing/authorizations` | [`V1\TestHelpers\Issuing\AuthorizationsApi::post()`](../src/Api/V1/TestHelpers/Issuing/AuthorizationsApi.php#L15) |
| Capture a test-mode authorization | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/capture` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\CaptureApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/CaptureApi.php#L16) |
| Expire a test-mode authorization | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/expire` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\ExpireApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/ExpireApi.php#L16) |
| Finalize a test-mode authorization's amount | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/finalize_amount` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmountApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/FinalizeAmountApi.php#L16) |
| Respond to fraud challenge | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/fraud_challenges/respond` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FraudChallenges\RespondApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/FraudChallenges/RespondApi.php#L16) |
| Increment a test-mode authorization | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/increment` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\IncrementApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/IncrementApi.php#L16) |
| Reverse a test-mode authorization | POST | `/v1/test_helpers/issuing/authorizations/{authorization}/reverse` | [`V1\TestHelpers\Issuing\Authorizations\ByAuthorization\ReverseApi::postByAuthorization()`](../src/Api/V1/TestHelpers/Issuing/Authorizations/ByAuthorization/ReverseApi.php#L16) |
| Deliver a testmode card | POST | `/v1/test_helpers/issuing/cards/{card}/shipping/deliver` | [`V1\TestHelpers\Issuing\Cards\ByCard\Shipping\DeliverApi::postByCard()`](../src/Api/V1/TestHelpers/Issuing/Cards/ByCard/Shipping/DeliverApi.php#L16) |
| Fail a testmode card | POST | `/v1/test_helpers/issuing/cards/{card}/shipping/fail` | [`V1\TestHelpers\Issuing\Cards\ByCard\Shipping\FailApi::postByCard()`](../src/Api/V1/TestHelpers/Issuing/Cards/ByCard/Shipping/FailApi.php#L16) |
| Return a testmode card | POST | `/v1/test_helpers/issuing/cards/{card}/shipping/return` | [`V1\TestHelpers\Issuing\Cards\ByCard\Shipping\ReturnModelApi::postByCard()`](../src/Api/V1/TestHelpers/Issuing/Cards/ByCard/Shipping/ReturnModelApi.php#L16) |
| Ship a testmode card | POST | `/v1/test_helpers/issuing/cards/{card}/shipping/ship` | [`V1\TestHelpers\Issuing\Cards\ByCard\Shipping\ShipApi::postByCard()`](../src/Api/V1/TestHelpers/Issuing/Cards/ByCard/Shipping/ShipApi.php#L16) |
| Submit a testmode card | POST | `/v1/test_helpers/issuing/cards/{card}/shipping/submit` | [`V1\TestHelpers\Issuing\Cards\ByCard\Shipping\SubmitApi::postByCard()`](../src/Api/V1/TestHelpers/Issuing/Cards/ByCard/Shipping/SubmitApi.php#L16) |
| Activate a testmode personalization design | POST | `/v1/test_helpers/issuing/personalization_designs/{personalization_design}/activate` | [`V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\ActivateApi::postByPersonalizationDesign()`](../src/Api/V1/TestHelpers/Issuing/PersonalizationDesigns/ByPersonalizationDesign/ActivateApi.php#L16) |
| Deactivate a testmode personalization design | POST | `/v1/test_helpers/issuing/personalization_designs/{personalization_design}/deactivate` | [`V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\DeactivateApi::postByPersonalizationDesign()`](../src/Api/V1/TestHelpers/Issuing/PersonalizationDesigns/ByPersonalizationDesign/DeactivateApi.php#L16) |
| Reject a testmode personalization design | POST | `/v1/test_helpers/issuing/personalization_designs/{personalization_design}/reject` | [`V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\RejectApi::postByPersonalizationDesign()`](../src/Api/V1/TestHelpers/Issuing/PersonalizationDesigns/ByPersonalizationDesign/RejectApi.php#L16) |
| Create a test-mode settlement | POST | `/v1/test_helpers/issuing/settlements` | [`V1\TestHelpers\Issuing\SettlementsApi::post()`](../src/Api/V1/TestHelpers/Issuing/SettlementsApi.php#L15) |
| Complete a test-mode settlement | POST | `/v1/test_helpers/issuing/settlements/{settlement}/complete` | [`V1\TestHelpers\Issuing\Settlements\BySettlement\CompleteApi::postBySettlement()`](../src/Api/V1/TestHelpers/Issuing/Settlements/BySettlement/CompleteApi.php#L16) |
| Create a test-mode force capture | POST | `/v1/test_helpers/issuing/transactions/create_force_capture` | [`V1\TestHelpers\Issuing\Transactions\CreateForceCaptureApi::post()`](../src/Api/V1/TestHelpers/Issuing/Transactions/CreateForceCaptureApi.php#L15) |
| Create a test-mode unlinked refund | POST | `/v1/test_helpers/issuing/transactions/create_unlinked_refund` | [`V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefundApi::post()`](../src/Api/V1/TestHelpers/Issuing/Transactions/CreateUnlinkedRefundApi.php#L15) |
| Refund a test-mode transaction | POST | `/v1/test_helpers/issuing/transactions/{transaction}/refund` | [`V1\TestHelpers\Issuing\Transactions\ByTransaction\RefundApi::postByTransaction()`](../src/Api/V1/TestHelpers/Issuing/Transactions/ByTransaction/RefundApi.php#L16) |
| Expire a pending refund. | POST | `/v1/test_helpers/refunds/{refund}/expire` | [`V1\TestHelpers\Refunds\ByRefund\ExpireApi::postByRefund()`](../src/Api/V1/TestHelpers/Refunds/ByRefund/ExpireApi.php#L15) |
| Simulate presenting a payment method | POST | `/v1/test_helpers/terminal/readers/{reader}/present_payment_method` | [`V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethodApi::postByReader()`](../src/Api/V1/TestHelpers/Terminal/Readers/ByReader/PresentPaymentMethodApi.php#L16) |
| Simulate a successful input collection | POST | `/v1/test_helpers/terminal/readers/{reader}/succeed_input_collection` | [`V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollectionApi::postByReader()`](../src/Api/V1/TestHelpers/Terminal/Readers/ByReader/SucceedInputCollectionApi.php#L16) |
| Simulate an input collection timeout | POST | `/v1/test_helpers/terminal/readers/{reader}/timeout_input_collection` | [`V1\TestHelpers\Terminal\Readers\ByReader\TimeoutInputCollectionApi::postByReader()`](../src/Api/V1/TestHelpers/Terminal/Readers/ByReader/TimeoutInputCollectionApi.php#L16) |
| List all test clocks | GET | `/v1/test_helpers/test_clocks` | [`V1\TestHelpers\TestClocksApi::get()`](../src/Api/V1/TestHelpers/TestClocksApi.php#L20) |
| Create a test clock | POST | `/v1/test_helpers/test_clocks` | [`V1\TestHelpers\TestClocksApi::post()`](../src/Api/V1/TestHelpers/TestClocksApi.php#L43) |
| Delete a test clock | DELETE | `/v1/test_helpers/test_clocks/{test_clock}` | [`V1\TestHelpers\TestClocksApi::deleteByTestClock()`](../src/Api/V1/TestHelpers/TestClocksApi.php#L67) |
| Retrieve a test clock | GET | `/v1/test_helpers/test_clocks/{test_clock}` | [`V1\TestHelpers\TestClocksApi::getByTestClock()`](../src/Api/V1/TestHelpers/TestClocksApi.php#L90) |
| Advance a test clock | POST | `/v1/test_helpers/test_clocks/{test_clock}/advance` | [`V1\TestHelpers\TestClocks\ByTestClock\AdvanceApi::postByTestClock()`](../src/Api/V1/TestHelpers/TestClocks/ByTestClock/AdvanceApi.php#L16) |
| Test mode: Fail an InboundTransfer | POST | `/v1/test_helpers/treasury/inbound_transfers/{id}/fail` | [`V1\TestHelpers\Treasury\InboundTransfers\ById\FailApi::postById()`](../src/Api/V1/TestHelpers/Treasury/InboundTransfers/ById/FailApi.php#L16) |
| Test mode: Return an InboundTransfer | POST | `/v1/test_helpers/treasury/inbound_transfers/{id}/return` | [`V1\TestHelpers\Treasury\InboundTransfers\ById\ReturnModelApi::postById()`](../src/Api/V1/TestHelpers/Treasury/InboundTransfers/ById/ReturnModelApi.php#L16) |
| Test mode: Succeed an InboundTransfer | POST | `/v1/test_helpers/treasury/inbound_transfers/{id}/succeed` | [`V1\TestHelpers\Treasury\InboundTransfers\ById\SucceedApi::postById()`](../src/Api/V1/TestHelpers/Treasury/InboundTransfers/ById/SucceedApi.php#L16) |
| Test mode: Update an OutboundPayment | POST | `/v1/test_helpers/treasury/outbound_payments/{id}` | [`V1\TestHelpers\Treasury\OutboundPaymentsApi::postById()`](../src/Api/V1/TestHelpers/Treasury/OutboundPaymentsApi.php#L16) |
| Test mode: Fail an OutboundPayment | POST | `/v1/test_helpers/treasury/outbound_payments/{id}/fail` | [`V1\TestHelpers\Treasury\OutboundPayments\ById\FailApi::postById()`](../src/Api/V1/TestHelpers/Treasury/OutboundPayments/ById/FailApi.php#L16) |
| Test mode: Post an OutboundPayment | POST | `/v1/test_helpers/treasury/outbound_payments/{id}/post` | [`V1\TestHelpers\Treasury\OutboundPayments\ById\PostApi::postById()`](../src/Api/V1/TestHelpers/Treasury/OutboundPayments/ById/PostApi.php#L16) |
| Test mode: Return an OutboundPayment | POST | `/v1/test_helpers/treasury/outbound_payments/{id}/return` | [`V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnModelApi::postById()`](../src/Api/V1/TestHelpers/Treasury/OutboundPayments/ById/ReturnModelApi.php#L16) |
| Test mode: Update an OutboundTransfer | POST | `/v1/test_helpers/treasury/outbound_transfers/{outbound_transfer}` | [`V1\TestHelpers\Treasury\OutboundTransfersApi::postByOutboundTransfer()`](../src/Api/V1/TestHelpers/Treasury/OutboundTransfersApi.php#L16) |
| Test mode: Fail an OutboundTransfer | POST | `/v1/test_helpers/treasury/outbound_transfers/{outbound_transfer}/fail` | [`V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\FailApi::postByOutboundTransfer()`](../src/Api/V1/TestHelpers/Treasury/OutboundTransfers/ByOutboundTransfer/FailApi.php#L16) |
| Test mode: Post an OutboundTransfer | POST | `/v1/test_helpers/treasury/outbound_transfers/{outbound_transfer}/post` | [`V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\PostApi::postByOutboundTransfer()`](../src/Api/V1/TestHelpers/Treasury/OutboundTransfers/ByOutboundTransfer/PostApi.php#L16) |
| Test mode: Return an OutboundTransfer | POST | `/v1/test_helpers/treasury/outbound_transfers/{outbound_transfer}/return` | [`V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnModelApi::postByOutboundTransfer()`](../src/Api/V1/TestHelpers/Treasury/OutboundTransfers/ByOutboundTransfer/ReturnModelApi.php#L16) |
| Test mode: Create a ReceivedCredit | POST | `/v1/test_helpers/treasury/received_credits` | [`V1\TestHelpers\Treasury\ReceivedCreditsApi::post()`](../src/Api/V1/TestHelpers/Treasury/ReceivedCreditsApi.php#L15) |
| Test mode: Create a ReceivedDebit | POST | `/v1/test_helpers/treasury/received_debits` | [`V1\TestHelpers\Treasury\ReceivedDebitsApi::post()`](../src/Api/V1/TestHelpers/Treasury/ReceivedDebitsApi.php#L15) |
| List all 3D Secure Authentications | GET | `/v1/three_d_secure/authentications` | [`V1\ThreeDSecure\AuthenticationsApi::get()`](../src/Api/V1/ThreeDSecure/AuthenticationsApi.php#L19) |
| Create a 3DS Authentication | POST | `/v1/three_d_secure/authentications` | [`V1\ThreeDSecure\AuthenticationsApi::post()`](../src/Api/V1/ThreeDSecure/AuthenticationsApi.php#L42) |
| Retrieve a 3DS Authentication | GET | `/v1/three_d_secure/authentications/{authentication}` | [`V1\ThreeDSecure\AuthenticationsApi::getByAuthentication()`](../src/Api/V1/ThreeDSecure/AuthenticationsApi.php#L66) |
| Cancel a 3DS Authentication | POST | `/v1/three_d_secure/authentications/{authentication}/cancel` | [`V1\ThreeDSecure\Authentications\ByAuthentication\CancelApi::postByAuthentication()`](../src/Api/V1/ThreeDSecure/Authentications/ByAuthentication/CancelApi.php#L16) |
| Submit a 3DS Authentication | POST | `/v1/three_d_secure/authentications/{authentication}/submit` | [`V1\ThreeDSecure\Authentications\ByAuthentication\SubmitApi::postByAuthentication()`](../src/Api/V1/ThreeDSecure/Authentications/ByAuthentication/SubmitApi.php#L16) |
| Create a bank account token | POST | `/v1/tokens` | [`V1\TokensApi::post()`](../src/Api/V1/TokensApi.php#L16) |
| Retrieve a token | GET | `/v1/tokens/{token}` | [`V1\TokensApi::getByToken()`](../src/Api/V1/TokensApi.php#L40) |
| List all top-ups | GET | `/v1/topups` | [`V1\TopupsApi::get()`](../src/Api/V1/TopupsApi.php#L19) |
| Create a top-up | POST | `/v1/topups` | [`V1\TopupsApi::post()`](../src/Api/V1/TopupsApi.php#L42) |
| Retrieve a top-up | GET | `/v1/topups/{topup}` | [`V1\TopupsApi::getByTopup()`](../src/Api/V1/TopupsApi.php#L66) |
| Update a top-up | POST | `/v1/topups/{topup}` | [`V1\TopupsApi::postByTopup()`](../src/Api/V1/TopupsApi.php#L91) |
| Cancel a top-up | POST | `/v1/topups/{topup}/cancel` | [`V1\Topups\ByTopup\CancelApi::postByTopup()`](../src/Api/V1/Topups/ByTopup/CancelApi.php#L15) |
| List all transfers | GET | `/v1/transfers` | [`V1\TransfersApi::get()`](../src/Api/V1/TransfersApi.php#L19) |
| Create a transfer | POST | `/v1/transfers` | [`V1\TransfersApi::post()`](../src/Api/V1/TransfersApi.php#L42) |
| List all reversals | GET | `/v1/transfers/{id}/reversals` | [`V1\Transfers\ById\ReversalsApi::getById()`](../src/Api/V1/Transfers/ById/ReversalsApi.php#L17) |
| Create a transfer reversal | POST | `/v1/transfers/{id}/reversals` | [`V1\Transfers\ById\ReversalsApi::postById()`](../src/Api/V1/Transfers/ById/ReversalsApi.php#L42) |
| Retrieve a transfer | GET | `/v1/transfers/{transfer}` | [`V1\TransfersApi::getByTransfer()`](../src/Api/V1/TransfersApi.php#L66) |
| Update a transfer | POST | `/v1/transfers/{transfer}` | [`V1\TransfersApi::postByTransfer()`](../src/Api/V1/TransfersApi.php#L91) |
| Retrieve a reversal | GET | `/v1/transfers/{transfer}/reversals/{id}` | [`V1\Transfers\ByTransfer\ReversalsApi::getByTransferAndId()`](../src/Api/V1/Transfers/ByTransfer/ReversalsApi.php#L16) |
| Update a reversal | POST | `/v1/transfers/{transfer}/reversals/{id}` | [`V1\Transfers\ByTransfer\ReversalsApi::postByTransferAndId()`](../src/Api/V1/Transfers/ByTransfer/ReversalsApi.php#L41) |
| List all CreditReversals | GET | `/v1/treasury/credit_reversals` | [`V1\Treasury\CreditReversalsApi::get()`](../src/Api/V1/Treasury/CreditReversalsApi.php#L19) |
| Create a CreditReversal | POST | `/v1/treasury/credit_reversals` | [`V1\Treasury\CreditReversalsApi::post()`](../src/Api/V1/Treasury/CreditReversalsApi.php#L42) |
| Retrieve a CreditReversal | GET | `/v1/treasury/credit_reversals/{credit_reversal}` | [`V1\Treasury\CreditReversalsApi::getByCreditReversal()`](../src/Api/V1/Treasury/CreditReversalsApi.php#L66) |
| List all DebitReversals | GET | `/v1/treasury/debit_reversals` | [`V1\Treasury\DebitReversalsApi::get()`](../src/Api/V1/Treasury/DebitReversalsApi.php#L19) |
| Create a DebitReversal | POST | `/v1/treasury/debit_reversals` | [`V1\Treasury\DebitReversalsApi::post()`](../src/Api/V1/Treasury/DebitReversalsApi.php#L42) |
| Retrieve a DebitReversal | GET | `/v1/treasury/debit_reversals/{debit_reversal}` | [`V1\Treasury\DebitReversalsApi::getByDebitReversal()`](../src/Api/V1/Treasury/DebitReversalsApi.php#L66) |
| List all FinancialAccounts | GET | `/v1/treasury/financial_accounts` | [`V1\Treasury\FinancialAccountsApi::get()`](../src/Api/V1/Treasury/FinancialAccountsApi.php#L20) |
| Create a FinancialAccount | POST | `/v1/treasury/financial_accounts` | [`V1\Treasury\FinancialAccountsApi::post()`](../src/Api/V1/Treasury/FinancialAccountsApi.php#L43) |
| Retrieve a FinancialAccount | GET | `/v1/treasury/financial_accounts/{financial_account}` | [`V1\Treasury\FinancialAccountsApi::getByFinancialAccount()`](../src/Api/V1/Treasury/FinancialAccountsApi.php#L67) |
| Update a FinancialAccount | POST | `/v1/treasury/financial_accounts/{financial_account}` | [`V1\Treasury\FinancialAccountsApi::postByFinancialAccount()`](../src/Api/V1/Treasury/FinancialAccountsApi.php#L92) |
| Close a FinancialAccount | POST | `/v1/treasury/financial_accounts/{financial_account}/close` | [`V1\Treasury\FinancialAccounts\ByFinancialAccount\CloseApi::postByFinancialAccount()`](../src/Api/V1/Treasury/FinancialAccounts/ByFinancialAccount/CloseApi.php#L16) |
| Retrieve FinancialAccount Features | GET | `/v1/treasury/financial_accounts/{financial_account}/features` | [`V1\Treasury\FinancialAccounts\ByFinancialAccount\FeaturesApi::getByFinancialAccount()`](../src/Api/V1/Treasury/FinancialAccounts/ByFinancialAccount/FeaturesApi.php#L17) |
| Update FinancialAccount Features | POST | `/v1/treasury/financial_accounts/{financial_account}/features` | [`V1\Treasury\FinancialAccounts\ByFinancialAccount\FeaturesApi::postByFinancialAccount()`](../src/Api/V1/Treasury/FinancialAccounts/ByFinancialAccount/FeaturesApi.php#L42) |
| List all InboundTransfers | GET | `/v1/treasury/inbound_transfers` | [`V1\Treasury\InboundTransfersApi::get()`](../src/Api/V1/Treasury/InboundTransfersApi.php#L19) |
| Create an InboundTransfer | POST | `/v1/treasury/inbound_transfers` | [`V1\Treasury\InboundTransfersApi::post()`](../src/Api/V1/Treasury/InboundTransfersApi.php#L42) |
| Retrieve an InboundTransfer | GET | `/v1/treasury/inbound_transfers/{id}` | [`V1\Treasury\InboundTransfersApi::getById()`](../src/Api/V1/Treasury/InboundTransfersApi.php#L66) |
| Cancel an InboundTransfer | POST | `/v1/treasury/inbound_transfers/{inbound_transfer}/cancel` | [`V1\Treasury\InboundTransfers\ByInboundTransfer\CancelApi::postByInboundTransfer()`](../src/Api/V1/Treasury/InboundTransfers/ByInboundTransfer/CancelApi.php#L16) |
| List all OutboundPayments | GET | `/v1/treasury/outbound_payments` | [`V1\Treasury\OutboundPaymentsApi::get()`](../src/Api/V1/Treasury/OutboundPaymentsApi.php#L19) |
| Create an OutboundPayment | POST | `/v1/treasury/outbound_payments` | [`V1\Treasury\OutboundPaymentsApi::post()`](../src/Api/V1/Treasury/OutboundPaymentsApi.php#L42) |
| Retrieve an OutboundPayment | GET | `/v1/treasury/outbound_payments/{id}` | [`V1\Treasury\OutboundPaymentsApi::getById()`](../src/Api/V1/Treasury/OutboundPaymentsApi.php#L66) |
| Cancel an OutboundPayment | POST | `/v1/treasury/outbound_payments/{id}/cancel` | [`V1\Treasury\OutboundPayments\ById\CancelApi::postById()`](../src/Api/V1/Treasury/OutboundPayments/ById/CancelApi.php#L16) |
| List all OutboundTransfers | GET | `/v1/treasury/outbound_transfers` | [`V1\Treasury\OutboundTransfersApi::get()`](../src/Api/V1/Treasury/OutboundTransfersApi.php#L19) |
| Create an OutboundTransfer | POST | `/v1/treasury/outbound_transfers` | [`V1\Treasury\OutboundTransfersApi::post()`](../src/Api/V1/Treasury/OutboundTransfersApi.php#L42) |
| Retrieve an OutboundTransfer | GET | `/v1/treasury/outbound_transfers/{outbound_transfer}` | [`V1\Treasury\OutboundTransfersApi::getByOutboundTransfer()`](../src/Api/V1/Treasury/OutboundTransfersApi.php#L66) |
| Cancel an OutboundTransfer | POST | `/v1/treasury/outbound_transfers/{outbound_transfer}/cancel` | [`V1\Treasury\OutboundTransfers\ByOutboundTransfer\CancelApi::postByOutboundTransfer()`](../src/Api/V1/Treasury/OutboundTransfers/ByOutboundTransfer/CancelApi.php#L16) |
| List all ReceivedCredits | GET | `/v1/treasury/received_credits` | [`V1\Treasury\ReceivedCreditsApi::get()`](../src/Api/V1/Treasury/ReceivedCreditsApi.php#L18) |
| Retrieve a ReceivedCredit | GET | `/v1/treasury/received_credits/{id}` | [`V1\Treasury\ReceivedCreditsApi::getById()`](../src/Api/V1/Treasury/ReceivedCreditsApi.php#L41) |
| List all ReceivedDebits | GET | `/v1/treasury/received_debits` | [`V1\Treasury\ReceivedDebitsApi::get()`](../src/Api/V1/Treasury/ReceivedDebitsApi.php#L18) |
| Retrieve a ReceivedDebit | GET | `/v1/treasury/received_debits/{id}` | [`V1\Treasury\ReceivedDebitsApi::getById()`](../src/Api/V1/Treasury/ReceivedDebitsApi.php#L41) |
| List all TransactionEntries | GET | `/v1/treasury/transaction_entries` | [`V1\Treasury\TransactionEntriesApi::get()`](../src/Api/V1/Treasury/TransactionEntriesApi.php#L18) |
| Retrieve a TransactionEntry | GET | `/v1/treasury/transaction_entries/{id}` | [`V1\Treasury\TransactionEntriesApi::getById()`](../src/Api/V1/Treasury/TransactionEntriesApi.php#L41) |
| List all Transactions | GET | `/v1/treasury/transactions` | [`V1\Treasury\TransactionsApi::get()`](../src/Api/V1/Treasury/TransactionsApi.php#L18) |
| Retrieve a Transaction | GET | `/v1/treasury/transactions/{id}` | [`V1\Treasury\TransactionsApi::getById()`](../src/Api/V1/Treasury/TransactionsApi.php#L41) |
| List all webhook endpoints | GET | `/v1/webhook_endpoints` | [`V1\WebhookEndpointsApi::get()`](../src/Api/V1/WebhookEndpointsApi.php#L19) |
| Create a webhook endpoint | POST | `/v1/webhook_endpoints` | [`V1\WebhookEndpointsApi::post()`](../src/Api/V1/WebhookEndpointsApi.php#L42) |
| Delete a webhook endpoint | DELETE | `/v1/webhook_endpoints/{webhook_endpoint}` | [`V1\WebhookEndpointsApi::deleteByWebhookEndpoint()`](../src/Api/V1/WebhookEndpointsApi.php#L66) |
| Retrieve a webhook endpoint | GET | `/v1/webhook_endpoints/{webhook_endpoint}` | [`V1\WebhookEndpointsApi::getByWebhookEndpoint()`](../src/Api/V1/WebhookEndpointsApi.php#L89) |
| Update a webhook endpoint | POST | `/v1/webhook_endpoints/{webhook_endpoint}` | [`V1\WebhookEndpointsApi::postByWebhookEndpoint()`](../src/Api/V1/WebhookEndpointsApi.php#L114) |
