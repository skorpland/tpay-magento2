define(
    [
        'uiComponent',
        'Magento_Checkout/js/model/payment/renderer-list'
    ],
    function (Component, rendererList) {
        'use strict';
        rendererList.push({
            type: 'tpay',
            component: 'Tpay_Magento/js/view/payment/method-renderer/tpay-method'
        });
        /** Add view logic here if needed */
        return Component.extend({});
    }
);
