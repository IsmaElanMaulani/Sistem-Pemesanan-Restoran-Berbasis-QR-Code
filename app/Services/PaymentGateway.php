<?php

namespace App\Services;

interface PaymentGateway
{
    /**
     * Create a payment token or redirect URL for a paymentable item (Pesanan, PreOrder, or Reservasi).
     *
     * @param mixed $transaction The transaction model (Pesanan, PreOrder, or Reservasi)
     * @return array Contains 'token', 'redirect_url', and gateway response details
     */
    public function createTransaction($transaction): array;

    /**
     * Handle notification webhook callback from the gateway.
     *
     * @param array $payload Webhook payload data
     * @return array Standardized result: 'order_id', 'status' (lunas|pending|gagal), 'metode', 'nominal'
     */
    public function handleNotification(array $payload): array;
}
