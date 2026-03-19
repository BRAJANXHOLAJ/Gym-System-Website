<?php

require_once __DIR__ . '/../config/stripe.php';
require_once __DIR__ . '/../../vendor/stripe/init.php';

class PaymentController
{
    public static function createCheckoutSession($conn, $userId, $planId)
    {
        // 1. Fetch membership plan
        $s0           tmt = $conn->prepare(
            "SELECT id, name, price FROM membership_plans WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $planId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            return false;
        }

        $plan = $result->fetch_assoc();

        // 2. Convert price to cents (Stripe requirement)
        $amount = (int) round($plan['price'] * 100);
        if ($amount <= 0) {
            return false;
        }

        // 3. Set Stripe secret key
        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

        try {
            // 4. Create Stripe Checkout Session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'mode' => 'payment',
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $plan['name'] . ' Membership'
                        ],
                        'unit_amount' => $amount
                    ],
                    'quantity' => 1
                ]],
                'success_url' =>
                    'http://localhost/gym-system/member/payment_success.php?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' =>
                    'http://localhost/gym-system/member/payment_cancel.php',
                'metadata' => [
                    'user_id' => $userId,
                    'plan_id' => $planId
                ]
            ]);

            // 5. Store pending payment
            $stmt = $conn->prepare(
                "INSERT INTO payments (user_id, amount, status, created_at)
                 VALUES (?, ?, 'pending', NOW())"
            );
            $stmt->bind_param("id", $userId, $plan['price']);
            $stmt->execute();

            // 6. Redirect URL
            return $session->url;

        } catch (\Exception $e) {
            error_log("Stripe error: " . $e->getMessage());
            return false;
        }
    }
}
