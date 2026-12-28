<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\{
    AcssDebitPayments, AffirmPayments, AfterpayClearpayPayments, AlmaPayments, AmazonPayPayments, AppDistribution,
    AuBecsDebitPayments, BacsDebitPayments, BancontactPayments, BankTransferPayments, BilliePayments, BizumPayments,
    BlikPayments, BlikRecurringPayments, BoletoPayments, CardIssuing, CardPayments, CartesBancairesPayments,
    CashappPayments, CryptoPayments, EpsPayments, FpxPayments, GbBankTransferPayments, GiropayPayments, GrabpayPayments,
    IdealPayments, IndiaInternationalPayments, JcbPayments, JpBankTransferPayments, KakaoPayPayments, KlarnaPayments,
    KonbiniPayments, KrCardPayments, LegacyPayments, LinkPayments, MbWayPayments, MobilepayPayments, MultibancoPayments,
    MxBankTransferPayments, NaverPayPayments, NzBankAccountBecsDebitPayments, OxxoPayments, P24Payments,
    PayByBankPayments, PaycoPayments, PaynowPayments, PaypayPayments, PaytoPayments, PixPayments, PromptpayPayments,
    RevolutPayPayments, SamsungPayPayments, SatispayPayments, ScalapayPayments, SepaBankTransferPayments,
    SepaDebitPayments, SequraPayments, SofortPayments, SunbitPayments, SwishPayments, TaxReportingUs1099K,
    TaxReportingUs1099Misc, Transfers, Treasury, TwintPayments, UpiPayments, UsBankAccountAchPayments,
    UsBankTransferPayments, ZipPayments
};

final class Capabilities extends DTO
{
    public AcssDebitPayments $acss_debit_payments;

    public AffirmPayments $affirm_payments;

    public AfterpayClearpayPayments $afterpay_clearpay_payments;

    public AlmaPayments $alma_payments;

    public AmazonPayPayments $amazon_pay_payments;

    public AppDistribution $app_distribution;

    public AuBecsDebitPayments $au_becs_debit_payments;

    public BacsDebitPayments $bacs_debit_payments;

    public BancontactPayments $bancontact_payments;

    public BankTransferPayments $bank_transfer_payments;

    public BilliePayments $billie_payments;

    public BizumPayments $bizum_payments;

    public BlikPayments $blik_payments;

    public BlikRecurringPayments $blik_recurring_payments;

    public BoletoPayments $boleto_payments;

    public CardIssuing $card_issuing;

    public CardPayments $card_payments;

    public CartesBancairesPayments $cartes_bancaires_payments;

    public CashappPayments $cashapp_payments;

    public CryptoPayments $crypto_payments;

    public EpsPayments $eps_payments;

    public FpxPayments $fpx_payments;

    public GbBankTransferPayments $gb_bank_transfer_payments;

    public GiropayPayments $giropay_payments;

    public GrabpayPayments $grabpay_payments;

    public IdealPayments $ideal_payments;

    public IndiaInternationalPayments $india_international_payments;

    public JcbPayments $jcb_payments;

    public JpBankTransferPayments $jp_bank_transfer_payments;

    public KakaoPayPayments $kakao_pay_payments;

    public KlarnaPayments $klarna_payments;

    public KonbiniPayments $konbini_payments;

    public KrCardPayments $kr_card_payments;

    public LegacyPayments $legacy_payments;

    public LinkPayments $link_payments;

    public MbWayPayments $mb_way_payments;

    public MobilepayPayments $mobilepay_payments;

    public MultibancoPayments $multibanco_payments;

    public MxBankTransferPayments $mx_bank_transfer_payments;

    public NaverPayPayments $naver_pay_payments;

    public NzBankAccountBecsDebitPayments $nz_bank_account_becs_debit_payments;

    public OxxoPayments $oxxo_payments;

    public P24Payments $p24_payments;

    public PayByBankPayments $pay_by_bank_payments;

    public PaycoPayments $payco_payments;

    public PaynowPayments $paynow_payments;

    public PaypayPayments $paypay_payments;

    public PaytoPayments $payto_payments;

    public PixPayments $pix_payments;

    public PromptpayPayments $promptpay_payments;

    public RevolutPayPayments $revolut_pay_payments;

    public SamsungPayPayments $samsung_pay_payments;

    public SatispayPayments $satispay_payments;

    public ScalapayPayments $scalapay_payments;

    public SepaBankTransferPayments $sepa_bank_transfer_payments;

    public SepaDebitPayments $sepa_debit_payments;

    public SequraPayments $sequra_payments;

    public SofortPayments $sofort_payments;

    public SunbitPayments $sunbit_payments;

    public SwishPayments $swish_payments;

    public TaxReportingUs1099K $tax_reporting_us_1099_k;

    public TaxReportingUs1099Misc $tax_reporting_us_1099_misc;

    public Transfers $transfers;

    public Treasury $treasury;

    public TwintPayments $twint_payments;

    public UpiPayments $upi_payments;

    public UsBankAccountAchPayments $us_bank_account_ach_payments;

    public UsBankTransferPayments $us_bank_transfer_payments;

    public ZipPayments $zip_payments;
}
