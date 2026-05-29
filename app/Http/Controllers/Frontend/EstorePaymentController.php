<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EstorePayment;
use App\Models\EstoreProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class EstorePaymentController extends Controller
{
    protected $razorpayKey;
    protected $razorpaySecret;

    public function __construct()
    {
        $this->razorpayKey = env('RAZORPAY_KEY');
        $this->razorpaySecret = env('RAZORPAY_SECRET');
    }

    /**
     * Create Razorpay Order
     */
    public function createOrder(Request $request)
    {
        $product = EstoreProduct::where('id', $request->product_id)
            ->where('status', true)
            ->where('pricing_type', 'paid')
            ->firstOrFail();

        $api = new Api($this->razorpayKey, $this->razorpaySecret);

        $orderData = [
            'receipt' => 'order_' . time(),
            'amount' => $product->price * 100, // Convert to paise
            'currency' => 'INR',
            'payment_capture' => 1 // Auto capture
        ];

        $razorpayOrder = $api->order->create($orderData);

        // Store order details in session
        session([
            'payment_product_id' => $product->id,
            'payment_amount' => $product->price,
            'razorpay_order_id' => $razorpayOrder->id
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $razorpayOrder->id,
            'amount' => $product->price,
            'product_name' => $product->title,
            'key' => $this->razorpayKey
        ]);
    }

    /**
     * Verify Payment and Save Record
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'product_id' => 'required|exists:estore_products,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10'
        ]);

        $api = new Api($this->razorpayKey, $this->razorpaySecret);

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Check if payment already exists
            $existingPayment = EstorePayment::where('razorpay_payment_id', $request->razorpay_payment_id)->first();
            if ($existingPayment) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment already verified',
                    'product_id' => $request->product_id
                ]);
            }

            // Get product
            $product = EstoreProduct::findOrFail($request->product_id);

            // Save payment record
            $payment = EstorePayment::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_signature' => $request->razorpay_signature,
                'amount' => $product->price,
                'status' => 'success',
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode
            ]);

            // Store in session that user has purchased this product
            $purchasedProducts = session()->get('purchased_products', []);
            if (!in_array($request->product_id, $purchasedProducts)) {
                $purchasedProducts[] = $request->product_id;
                session()->put('purchased_products', $purchasedProducts);
            }

            // Clear payment session data
            session()->forget(['payment_product_id', 'payment_amount', 'razorpay_order_id']);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'product_id' => $request->product_id
            ]);

        } catch (SignatureVerificationError $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user has purchased the product
     */
    public function checkPurchase(Request $request)
    {
        $productId = $request->product_id;
        $userId = Auth::id();

        $hasPurchased = false;

        if ($userId) {
            // Check in database for logged in users
            $hasPurchased = EstorePayment::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('status', 'success')
                ->exists();
        } else {
            // Check in session for guest users
            $purchasedProducts = session()->get('purchased_products', []);
            $hasPurchased = in_array($productId, $purchasedProducts);
        }

        return response()->json([
            'has_purchased' => $hasPurchased
        ]);
    }
}