<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Process a donation payment.
     */
    public function processPayment(Donation $donation, array $paymentData): array
    {
        $gateway = config('app.payment_gateway', 'mock');

        return match ($gateway) {
            'stripe' => $this->processStripePayment($donation, $paymentData),
            'paypal' => $this->processPayPalPayment($donation, $paymentData),
            default => $this->processMockPayment($donation, $paymentData),
        };
    }

    /**
     * Process payment using Stripe.
     */
    private function processStripePayment(Donation $donation, array $paymentData): array
    {
        // TODO: Implement Stripe payment processing
        // This would integrate with Stripe's API for actual payment processing
        
        return [
            'success' => true,
            'transaction_id' => 'stripe_' . Str::random(16),
            'details' => [
                'gateway' => 'stripe',
                'payment_method' => $paymentData['payment_method'] ?? 'card',
                'amount' => $donation->amount,
                'currency' => $donation->currency,
            ],
            'receipt_url' => null,
            'message' => 'Payment processed successfully',
        ];
    }

    /**
     * Process payment using PayPal.
     */
    private function processPayPalPayment(Donation $donation, array $paymentData): array
    {
        // TODO: Implement PayPal payment processing
        // This would integrate with PayPal's API for actual payment processing
        
        return [
            'success' => true,
            'transaction_id' => 'paypal_' . Str::random(16),
            'details' => [
                'gateway' => 'paypal',
                'payment_method' => $paymentData['payment_method'] ?? 'paypal',
                'amount' => $donation->amount,
                'currency' => $donation->currency,
            ],
            'receipt_url' => null,
            'message' => 'Payment processed successfully',
        ];
    }

    /**
     * Process payment using mock gateway (for development/testing).
     */
    private function processMockPayment(Donation $donation, array $paymentData): array
    {
        // Simulate payment processing delay
        usleep(500000); // 0.5 seconds

        // Simulate occasional payment failures (5% failure rate)
        if (rand(1, 100) <= 5) {
            return [
                'success' => false,
                'transaction_id' => null,
                'details' => [
                    'gateway' => 'mock',
                    'error' => 'Payment declined by bank',
                    'error_code' => 'card_declined',
                ],
                'message' => 'Payment was declined. Please try again with a different payment method.',
            ];
        }

        // Simulate company matching (if enabled)
        $companyMatchAmount = 0;
        if (config('app.enable_company_matching', false)) {
            $matchRate = config('app.company_match_rate', 0.5); // 50% match
            $companyMatchAmount = $donation->amount * $matchRate;
            
            $donation->update([
                'is_company_match' => true,
                'company_match_amount' => $companyMatchAmount,
            ]);
        }

        return [
            'success' => true,
            'transaction_id' => 'mock_' . Str::random(16),
            'details' => [
                'gateway' => 'mock',
                'payment_method' => $paymentData['payment_method'] ?? 'mock_card',
                'amount' => $donation->amount,
                'currency' => $donation->currency,
                'company_match_amount' => $companyMatchAmount,
                'processing_time' => '0.5s',
            ],
            'receipt_url' => route('donations.receipt', $donation->id),
            'message' => 'Payment processed successfully' . 
                ($companyMatchAmount > 0 ? " (Company matched: $" . number_format($companyMatchAmount, 2) . ")" : ""),
        ];
    }

    /**
     * Refund a donation.
     */
    public function refundDonation(Donation $donation, float $amount = null): array
    {
        $refundAmount = $amount ?? $donation->amount;
        
        if ($refundAmount > $donation->amount) {
            return [
                'success' => false,
                'message' => 'Refund amount cannot exceed original donation amount.',
            ];
        }

        // Update donation status
        $donation->update([
            'status' => 'refunded',
        ]);

        // Update campaign amount
        $donation->campaign->decrement('current_amount', $refundAmount);

        return [
            'success' => true,
            'refund_amount' => $refundAmount,
            'transaction_id' => 'refund_' . Str::random(16),
            'message' => 'Refund processed successfully',
        ];
    }

    /**
     * Get available payment methods.
     */
    public function getAvailablePaymentMethods(): array
    {
        return [
            'card' => [
                'name' => 'Credit/Debit Card',
                'icon' => 'credit-card',
                'description' => 'Visa, Mastercard, American Express',
            ],
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'paypal',
                'description' => 'Pay with your PayPal account',
            ],
            'bank_transfer' => [
                'name' => 'Bank Transfer',
                'icon' => 'bank',
                'description' => 'Direct bank transfer',
            ],
        ];
    }

    /**
     * Validate payment data.
     */
    public function validatePaymentData(array $paymentData): array
    {
        $errors = [];

        if (empty($paymentData['payment_method'])) {
            $errors[] = 'Payment method is required';
        }

        if (empty($paymentData['amount']) || $paymentData['amount'] <= 0) {
            $errors[] = 'Valid donation amount is required';
        }

        // Add more validation based on payment method
        if ($paymentData['payment_method'] === 'card') {
            if (empty($paymentData['card_token'])) {
                $errors[] = 'Card token is required for card payments';
            }
        }

        return $errors;
    }
} 