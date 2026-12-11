# Tpay Payment Extension for Magento 2

This extension integrates Tpay Checkout (`https://api.21t.cc/form/checkout.js`) and the Tpay API (`https://api.21t.cc/api/v1/`) with Magento 2, allowing merchants to accept UPI, QR, credit/debit cards, net banking, wallets, and EMI without redirecting away from the Magento store.

## Prerequisites

- Magento 2.x
- PHP with `php-curl` and `php-json` extensions enabled
- Tpay **API Key** (`Key ID`) and **API Key Secret** from [https://21t.cc/payment-gateway/apis/apikey](https://21t.cc/payment-gateway/apis/apikey)

## Installation

### Option 1: Manual Installation
1. Copy the contents of the `Magento/` directory into `app/code/Tpay/Magento/` in your Magento 2 root.
2. Run the Magento CLI commands from your Magento root:
   ```bash
   bin/magento module:enable Tpay_Magento
   bin/magento setup:upgrade
   bin/magento setup:di:compile
   bin/magento cache:flush
   ```

### Option 2: Composer
```bash
composer require tpay/magento
bin/magento module:enable Tpay_Magento
bin/magento setup:upgrade
bin/magento cache:flush
```

Verify the module is enabled with `bin/magento module:status` (`Tpay_Magento` should be listed under enabled modules).

## Configuration

1. In Magento Admin, go to **Stores -> Configuration -> Sales -> Payment Methods -> Tpay**.
2. Configure:
   - **Enabled** — Set to **Yes**
   - **Payment Action** — Choose **Authorize** or **Authorize and Capture**
   - **Title** & **Merchant Name** — Display title and brand name shown to customers
   - **API Key** & **API Key Secret** — From [https://21t.cc/payment-gateway/apis/apikey](https://21t.cc/payment-gateway/apis/apikey) (use test keys for sandbox testing)
   - **New Order Status**, **Applicable Countries**, **Sort Order**
3. Click **Save Config** and flush the Magento Cache (**System -> Cache Management**).

## Support

Visit [https://support.21t.cc](https://support.21t.cc) or [https://21t.cc](https://21t.cc) for support requests, or email support@21t.cc.
