<?php
namespace Opencart\Catalog\Controller\Checkout;

class Success extends \Opencart\System\Engine\Controller {
    public function index(): void {
        $this->load->language('checkout/success');

        $data['order_details'] = [];

        // Lấy dữ liệu đơn hàng trước khi xóa session
        if (isset($this->session->data['order_id'])) {
            $order_id = (int)$this->session->data['order_id'];

            $this->load->model('checkout/order');
            $order = $this->model_checkout_order->getOrder($order_id);

            if ($order) {
                // Ưu tiên địa chỉ giao hàng
                $prefix = !empty($order['shipping_address_1'])
                    ? 'shipping_'
                    : 'payment_';

                $address_parts = [];

                foreach (['address_1', 'address_2', 'city', 'zone', 'country'] as $field) {
                    $value = trim($order[$prefix . $field] ?? '');

                    if ($value !== '') {
                        $address_parts[] = $value;
                    }
                }

                $payment = $order['payment_method'] ?? '';

                if (is_array($payment)) {
                    $payment = $payment['name'] ?? '';
                }

                $data['order_details'] = [
                    'order_id' => $order['order_id'],
                    'date_added' => !empty($order['date_added'])
                        ? date('d/m/Y H:i', strtotime($order['date_added']))
                        : '',
                    'customer' => trim(($order['firstname'] ?? '') . ' ' . ($order['lastname'] ?? '')),
                    'telephone' => $order['telephone'] ?? '',
                    'email' => $order['email'] ?? '',
                    'payment_method' => $payment,
                    'address' => implode(', ', $address_parts),
                    'status' => $order['order_status'] ?: 'Pending'
                ];
            }

            // Xóa giỏ hàng và session sau khi đã lấy dữ liệu
            $this->cart->clear();

            unset($this->session->data['order_id']);
            unset($this->session->data['payment_method']);
            unset($this->session->data['payment_methods']);
            unset($this->session->data['shipping_method']);
            unset($this->session->data['shipping_methods']);
            unset($this->session->data['comment']);
            unset($this->session->data['agree']);
            unset($this->session->data['coupon']);
            unset($this->session->data['reward']);
        }

        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/home', 'language=' . $this->config->get('config_language'))
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_basket'),
            'href' => $this->url->link('checkout/cart', 'language=' . $this->config->get('config_language'))
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_checkout'),
            'href' => $this->url->link('checkout/checkout', 'language=' . $this->config->get('config_language'))
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_success'),
            'href' => $this->url->link('checkout/success', 'language=' . $this->config->get('config_language'))
        ];

        if ($this->customer->isLogged()) {
            $data['text_message'] = sprintf(
                $this->language->get('text_customer'),
                $this->url->link('account/account', 'language=' . $this->config->get('config_language') . '&customer_token=' . $this->session->data['customer_token']),
                $this->url->link('account/order', 'language=' . $this->config->get('config_language') . '&customer_token=' . $this->session->data['customer_token']),
                $this->url->link('account/download', 'language=' . $this->config->get('config_language') . '&customer_token=' . $this->session->data['customer_token']),
                $this->url->link('information/contact', 'language=' . $this->config->get('config_language'))
            );
        } else {
            $data['text_message'] = sprintf(
                $this->language->get('text_guest'),
                $this->url->link('information/contact', 'language=' . $this->config->get('config_language'))
            );
        }

        $data['continue'] = $this->url->link('common/home', 'language=' . $this->config->get('config_language'));

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');

        $this->response->setOutput($this->load->view('common/success', $data));
    }
}
