<?php

/*
namespace Modules\LMS\Http\Controllers\Frontend;

use Illuminate\Http\Request;

use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Modules\LMS\Services\Payment\PaymentService;

class PaymentController extends Controller
{

    public function success($method, Request $request)
    {
        // Traitement normal pour tous les types de paiement
        $result = PaymentService::success($method, $request->all());

        // Vérifier si c'est un achat d'organisation après le traitement normal
        $cartType = session()->get('type');
        if ($cartType === 'course_purchase') {
            // Appeler notre méthode pour gérer l'achat d'organisation
            \Modules\LMS\Repositories\Order\OrderRepository::handleOrganizationPurchase($result['order_id'], $method);

            // Rediriger vers le dashboard organisation
            return redirect()->route('organization.dashboard')
                ->with('success', 'Cours acheté avec succès ! Un lien d\'inscription a été généré automatiquement.');
        }

        return redirect()->route('transaction.success');
    }

    public function cancel()
    {
        return redirect()->route('checkout.page');
    }
}*/

namespace Modules\LMS\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Services\Payment\PaydunyaService;
use Modules\LMS\Services\Payment\PaymentService;

class PaymentController extends Controller
{
    /**
     * Method success
     */
    /*public function success($method, Request $request)
    {
        if ($method === 'paydunya') {
            $token = $request->input('token');

            // Vérifier le paiement avec Paydunya
            $verification = PaydunyaService::verifyPayment($token);

            if ($verification['status'] === 'completed') {
                // Traiter le paiement réussi
                PaydunyaService::success($method, [
                    'transaction_id' => $verification['receipt_number'],
                    'amount' => $verification['invoice']['total_amount'],
                    'status' => 'completed',
                    'custom_data' => $verification['custom_data'] ?? [],
                ]);

                return redirect()->route('transaction.success');
            }

            toastr()->error('Payment verification failed');

            return redirect()->route('checkout.page');
        }

        PaydunyaService::success($method, $request->all());

        return redirect()->route('transaction.success');
    }*/

    public function success($method, Request $request)
    {
        if ($method === 'paydunya') {
            $token = $request->input('token');

            if (!$token) {
                toastr()->error('Token de paiement manquant');
                return redirect()->route('checkout.page');
            }

            // Vérifier le paiement avec Paydunya
            $verification = PaydunyaService::verifyPayment($token);

            \Log::info('Payment verification:', $verification);

            if (isset($verification['status']) && $verification['status'] === 'completed') {
                // Traiter le paiement réussi avec PaymentService
                PaymentService::success($method, [
                    'transaction_id' => $verification['receipt_number'] ?? $token,
                    'amount' => $verification['invoice']['total_amount'] ?? 0,
                    'status' => 'completed',
                    'custom_data' => $verification['custom_data'] ?? []
                ]);

                // Rediriger les organisations vers leur dashboard
                if (auth()->check() && auth()->user()->organization) {
                    // handleOrganizationPurchase est déjà appelé dans OrderRepository::save()
                    // Pas besoin de le rappeler ici
                    \Log::info('🏢 Organization purchase - redirecting to dashboard');
                    
                    return redirect()->route('organization.courses.my')
                        ->with('success', translate('Course purchased successfully. An enrollment link was generated.'));
                }

                return redirect()->route('transaction.success');
            }

            toastr()->error('Le paiement n\'a pas été confirmé');
            return redirect()->route('checkout.page');
        }

        // Pour les autres méthodes de paiement
        PaymentService::success($method, $request->all());

        // Rediriger les organisations vers leur dashboard (autres méthodes)
        if (auth()->check() && auth()->user()->organization) {
            // handleOrganizationPurchase est déjà appelé dans OrderRepository::save()
            // Pas besoin de le rappeler ici
            \Log::info('🏢 Organization purchase (other method) - redirecting to dashboard');
            
            return redirect()->route('organization.courses.my')
                ->with('success', translate('Course purchased successfully. An enrollment link was generated.'));
        }

        return redirect()->route('transaction.success');
    }

    /**
     * Handle Paydunya callback
     */
    public function callback($method, Request $request)
    {
        if ($method === 'paydunya') {
            $result = PaydunyaService::handleCallback($request->all());

            if ($result['status'] === 'success') {
                // Traiter le paiement confirmé
                PaydunyaService::success($method, [
                    'transaction_id' => $result['data']['receipt_number'],
                    'amount' => $result['data']['invoice']['total_amount'],
                    'status' => 'completed',
                    'custom_data' => $result['custom_data'],
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Payment processed successfully',
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => $result['message'] ?? 'Payment processing failed',
            ], 400);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid payment method',
        ], 400);
    }

    /**
     * cancel payment
     */
    public function cancel()
    {
        toastr()->warning('Payment cancelled');

        return redirect()->route('checkout.page');
    }
}
