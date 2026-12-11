<?php

namespace Tpay\Magento\Controller\Payment;

use Tpay\Magento\Model\PaymentMethod;
use Magento\Framework\Controller\ResultFactory;

class Order extends \Tpay\Magento\Controller\BaseController
{
	protected $quote;

	protected $checkoutSession;

	protected $_currency = PaymentMethod::CURRENCY;
	/**
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Magento\Customer\Model\Session $customerSession
     * @param \Magento\Checkout\Model\Session $checkoutSession
     * @param \Magento\Tpay\Model\CheckoutFactory $checkoutFactory
     * @param \Magento\Tpay\Model\Config\Payment $tpayConfig
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Tpay\Magento\Model\CheckoutFactory $checkoutFactory,
        \Tpay\Magento\Model\Config $config,
        \Magento\Catalog\Model\Session $catalogSession
    ) {
        parent::__construct(
            $context,
            $customerSession,
            $checkoutSession,
            $config
        );

        $this->checkoutFactory = $checkoutFactory;
        $this->catalogSession = $catalogSession;
        $this->config = $config;
    }

    public function execute()
    {
        $quote = $this->getQuote();
        $amount = round((float) $quote->getBaseGrandTotal(), 2);
        $currency = strtoupper((string) ($quote->getBaseCurrencyCode() ?: 'INR'));
        $checkoutAmount = ($currency === 'INR')
            ? number_format($amount, 2, '.', '')
            : (int) round($amount * 100);

        $receipt_id = $quote->getId();
        $orderIdRef = 'MAG_' . $receipt_id;

        $payment_action = $this->config->getPaymentAction();

        $maze_version = $this->_objectManager->get('Magento\Framework\App\ProductMetadataInterface')->getVersion();
        $module_version = $this->_objectManager->get('Magento\Framework\Module\ModuleList')->getOne('Tpay_Magento')['setup_version'];

        $payment_capture = ($payment_action === 'authorize') ? 0 : 1;

        $code = 400;

        try
        {
            $order = $this->tpay->order->create([
                'amount'          => $amount,
                'order_id'        => $orderIdRef,
                'currency'        => $currency,
                'payment_capture' => $payment_capture
            ]);

            $responseContent = [
                'message'    => 'Unable to create your order. Please contact support.',
                'parameters' => []
            ];

            if (null !== $order && !empty($order->id))
            {
                $responseContent = [
                    'success'        => true,
                    'tpay_order'     => $order->id,
                    'order_id'       => $receipt_id,
                    'amount'         => $checkoutAmount,
                    'currency'       => $currency,
                    'quote_currency' => $quote->getQuoteCurrencyCode(),
                    'quote_amount'   => round((float) $quote->getGrandTotal(), 2),
                    'maze_version'   => $maze_version,
                    'module_version' => $module_version,
                ];

                $code = 200;

                $this->catalogSession->setTpayOrderID($order->id);
            }
        }
        catch(\Tpay\Api\Errors\Error $e)
        {
            $responseContent = [
                'message'   => $e->getMessage(),
                'parameters' => []
            ];
        }
        catch(\Exception $e)
        {
            $responseContent = [
                'message'   => $e->getMessage(),
                'parameters' => []
            ];
        }

        $response = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $response->setData($responseContent);
        $response->setHttpResponseCode($code);

        return $response;
    }

    public function getOrderID()
    {
        return $this->catalogSession->getTpayOrderID();
    }
}
