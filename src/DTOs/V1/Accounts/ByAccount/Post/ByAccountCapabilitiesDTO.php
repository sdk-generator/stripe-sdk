<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

/**
 * capabilities_param
 *
 * Each key of the dictionary represents a capability, and each capability
 * maps to its settings (for example, whether it has been requested or not). Each
 * capability is inactive until you have provided its specific
 * requirements and Stripe has verified them. An account might have some
 * of its requested capabilities be active and some be inactive.
 *
 * Required when [account.controller.stripe_dashboard.type](/api/accounts/create#create_account-controller-dashboard-type)
 * is `none`, which includes Custom accounts.
 */
final class ByAccountCapabilitiesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\DebitPaymentsDTO $acss_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\AffirmPaymentsDTO $affirm_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\ClearpayPaymentsDTO $afterpay_clearpay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\AlmaPaymentsDTO $alma_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PayPaymentsDTO $amazon_pay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\AppDistributionDTO $app_distribution;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\AuBecsDebitPayments\DebitPaymentsDTO $au_becs_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BacsDebitPayments\DebitPaymentsDTO $bacs_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BancontactPaymentsDTO $bancontact_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\TransferPaymentsDTO $bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BilliePaymentsDTO $billie_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BizumPaymentsDTO $bizum_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BlikPaymentsDTO $blik_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\RecurringPaymentsDTO $blik_recurring_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BoletoPaymentsDTO $boleto_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CardPaymentsDTO $card_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BancairesPaymentsDTO $cartes_bancaires_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CashappPaymentsDTO $cashapp_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CryptoPaymentsDTO $crypto_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\EpsPaymentsDTO $eps_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\FpxPaymentsDTO $fpx_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\GbBankTransferPayments\TransferPaymentsDTO $gb_bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\GiropayPaymentsDTO $giropay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\GrabpayPaymentsDTO $grabpay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\IdealPaymentsDTO $ideal_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\InternationalPaymentsDTO $india_international_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\JcbPaymentsDTO $jcb_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\JpBankTransferPayments\TransferPaymentsDTO $jp_bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\KakaoPayPayments\PayPaymentsDTO $kakao_pay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\KlarnaPaymentsDTO $klarna_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\KonbiniPaymentsDTO $konbini_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\KrCardPayments\CardPaymentsDTO $kr_card_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\LegacyPaymentsDTO $legacy_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\LinkPaymentsDTO $link_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\WayPaymentsDTO $mb_way_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\MobilepayPaymentsDTO $mobilepay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\MultibancoPaymentsDTO $multibanco_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\MxBankTransferPayments\TransferPaymentsDTO $mx_bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\NaverPayPayments\PayPaymentsDTO $naver_pay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\NzBankAccountBecsDebitPayments\DebitPaymentsDTO $nz_bank_account_becs_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\OxxoPaymentsDTO $oxxo_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\P24PaymentsDTO $p24_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\BankPaymentsDTO $pay_by_bank_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PaycoPaymentsDTO $payco_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PaynowPaymentsDTO $paynow_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PaypayPaymentsDTO $paypay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PaytoPaymentsDTO $payto_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PixPaymentsDTO $pix_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\PromptpayPaymentsDTO $promptpay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\RevolutPayPayments\PayPaymentsDTO $revolut_pay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SamsungPayPayments\PayPaymentsDTO $samsung_pay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SatispayPaymentsDTO $satispay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\ScalapayPaymentsDTO $scalapay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SepaBankTransferPayments\TransferPaymentsDTO $sepa_bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SepaDebitPayments\DebitPaymentsDTO $sepa_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SequraPaymentsDTO $sequra_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SofortPaymentsDTO $sofort_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SunbitPaymentsDTO $sunbit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SwishPaymentsDTO $swish_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\Value1099KDTO $tax_reporting_us_1099_k;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\Value1099MiscDTO $tax_reporting_us_1099_misc;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CapabilitiesTransfersDTO $transfers;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\CapabilitiesTreasuryDTO $treasury;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\TwintPaymentsDTO $twint_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\UpiPaymentsDTO $upi_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\AchPaymentsDTO $us_bank_account_ach_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\UsBankTransferPayments\TransferPaymentsDTO $us_bank_transfer_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\ZipPaymentsDTO $zip_payments;
}
