<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Services\DarajaService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Check if customer exists based on phone number (AJAX)
     */
    public function checkCustomer(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
        ]);

        $customer = Customer::where('phone_number', $request->phone_number)->first();

        if ($request->expectsJson()) {
            if ($customer) {

                session([
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'phone_number' => $customer->phone_number,
                    'id_number' => $customer->id_number,
                    'area_of_residence' => $customer->area_of_residence,
                ]);
                $request->session()->regenerate();

                return response()->json([
                    'registered' => true,
                    'redirect' => route('orders.create'),
                ]);
            } else {
                return response()->json([
                    'registered' => false,
                    'message' => 'Phone number not found. You are not registered. Proceed to registration.',
                    'redirect' => route('customer.register'),
                ]);
            }
        }

        if ($customer) {
            session([
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'phone_number' => $customer->phone_number,
                'id_number' => $customer->id_number,
                'area_of_residence' => $customer->area_of_residence,
            ]);
            $request->session()->regenerate();

            return redirect()->route('orders.create');
        }

        return redirect()->route('customer.register')
            ->with('error', 'Phone number not found. You need to register first.');
    }


    /**
     * Show registration form
     */
    public function registerForm()
    {
        return view('orders.register');
    }


    /**
     * Save customer registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:customers,phone_number',
            'id_number' => 'required|string|max:20',
            'area_of_residence' => 'required|string|max:255',
        ]);

        $customer = Customer::create([
            'name' => $request->customer_name,
            'phone_number' => $request->phone_number,
            'id_number' => $request->id_number,
            'area_of_residence' => $request->area_of_residence,
        ]);

        session([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'phone_number' => $customer->phone_number,
            'id_number' => $customer->id_number,
            'area_of_residence' => $customer->area_of_residence,
        ]);
        $request->session()->regenerate();

        return redirect()->route('orders.create')
            ->with('success', 'Registration successful! You can now place an order.');
    }


    /**
     * Show order page
     */
    public function create()
    {
        if (!session()->has('customer_id')) {
            return redirect()->route('customer.register')
                ->with('error', 'Please register first.');
        }

        $products = $this->catalog();

        return view('orders.create', compact('products'));
    }

    /** Server-owned catalog used for both display and order pricing. */
    private function catalog(): array
    {
        return collect([
            ['name'=>'Metre Box','description'=>'Powder-coated durable meter box','price'=>3500,'image'=>'metrebox.jpg'],
            ['name'=>'Adapter Box','description'=>'Strong electrical box','price'=>2000,'image'=>'adapterbox.jpg'],
            ['name'=>'Gate Light','description'=>'Energy-efficient outdoor light','price'=>1200,'image'=>'gatelight.jpg'],
            ['name'=>'LED Bulbs','description'=>'Bright, energy-saving LED bulbs','price'=>350,'image'=>'bulbs.jpg'],
            ['name'=>'Cooker Socket','description'=>'Heavy-duty safe socket','price'=>950,'image'=>'cookersocket.jpg'],

            ['name'=>'Tangit','price'=>600,'image'=>'tangit.jpg','description'=>'Strong adhesive for plumbing installations.'],
            ['name'=>'Full Moon Light','price'=>1800,'image'=>'fullmoon.jpg','description'=>'Stylish modern ceiling illumination.'],
            ['name'=>'Solar Lighting','price'=>4500,'image'=>'solar.jpg','description'=>'Eco-friendly solar lighting systems.'],
            ['name'=>'Solar Floodlights','price'=>6500,'image'=>'solarflood.jpg','description'=>'High-power outdoor solar floodlights for security and compound lighting.'],
            ['name'=>'Half Moon Light','price'=>1500,'image'=>'halfmoon.jpg','description'=>'Modern half-moon wall lighting for stylish indoor decor.'],
            ['name'=>'Single Pendant Light','price'=>2800,'image'=>'singlependant.jpg','description'=>'Elegant hanging light ideal for dining and kitchen areas.'],
            ['name'=>'Chandelier Lighting','price'=>12000,'image'=>'chandelier.jpg','description'=>'Luxury chandelier lighting for living rooms and halls.'],
            ['name'=>'Trunking','price'=>750,'image'=>'trunking.jpg','description'=>'Durable cable trunking for neat and secure wiring installations.'],
            ['name'=>'Wall Bracket','price'=>900,'image'=>'wallbracket.jpg','description'=>'Strong wall mounting brackets for lights and fixtures.'],
            ['name'=>'Pendant Lighting','price'=>3500,'image'=>'pendant.jpg','description'=>'Modern decorative pendant lighting for stylish interiors.'],
            ['name'=>'CCTV Camera','price'=>5500,'image'=>'cctv.jpg','description'=>'High-definition security surveillance cameras for homes and businesses.'],
        ])->values()->map(fn ($product, $index) => ['id' => $index] + $product)->all();
    }


    /**
     * Store order
     */
    public function store(Request $request, DarajaService $daraja)
    {
        $validated = $request->validate([
            'products' => 'required|array|max:16',
            'products.*.quantity' => 'required|integer|min:0|max:1000',
        ]);

        if (!session()->has('customer_id')) {
            return redirect()->route('customer.register')
                ->with('error', 'Please register first.');
        }

        $catalog = collect($this->catalog())->keyBy('id');
        $items = [];
        $total_price = 0;

        foreach ($validated['products'] as $productId => $selection) {
            $product = $catalog->get((int) $productId);
            $quantity = (int) $selection['quantity'];
            if (!$product || $quantity < 1) {
                continue;
            }

            $subtotal = $product['price'] * $quantity;
            $items[] = [
                'name' => $product['name'],
                'quantity' => $quantity,
                'price' => $product['price'],
                'subtotal' => $subtotal,
            ];
            $total_price += $subtotal;
        }

        if (empty($items)) {
            return back()->with('error', 'Please select at least one product.');
        }

        $order = Order::create([
            'customer_id' => session('customer_id'),
            'products' => $items,
            'total_price' => $total_price,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $callbackToken = Str::random(64);
        $order->update(['callback_token_hash' => hash('sha256', $callbackToken)]);

        try {
            $response = $daraja->stkPush(
                session('phone_number'),
                $total_price,
                'Order-' . $order->id,
                'Migua order payment',
                $callbackToken
            );

            $order->update([
                'payment_status' => 'pending',
                'checkout_request_id' => $response['CheckoutRequestID'] ?? null,
                'merchant_request_id' => $response['MerchantRequestID'] ?? null,
            ]);
        } catch (\Throwable $exception) {
            Log::error('M-Pesa STK Push failed.', [
                'order_id' => $order->id,
                'message' => $exception->getMessage(),
            ]);

            $order->update(['payment_status' => 'failed']);

            $message = app()->environment('local')
                ? 'M-Pesa payment could not start: ' . $exception->getMessage()
                : 'We could not start the M-Pesa payment. Please try again later.';

            return redirect()->route('orders.create')->with('error', $message);
        }

        return redirect()->route('my.orders')
            ->with('success', 'Order created. Check your phone and enter your M-Pesa PIN to complete payment.');
    }

    /**
     * Receive the asynchronous Daraja payment result.
     */
    public function mpesaCallback(Request $request)
    {
        $callback = $request->input('Body.stkCallback', []);
        if (!is_array($callback)) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }
        $checkoutRequestId = $callback['CheckoutRequestID'] ?? null;

        if (!is_string($checkoutRequestId) || $checkoutRequestId === '') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $order = Order::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$order) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $callbackToken = $request->query('token');
        if (!$order->callback_token_hash || !is_string($callbackToken)
            || !hash_equals($order->callback_token_hash, hash('sha256', $callbackToken))) {
            Log::warning('Rejected M-Pesa callback with invalid token.', ['order_id' => $order->id]);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $resultCode = (int) ($callback['ResultCode'] ?? 1);
        $metadataItems = $callback['CallbackMetadata']['Item'] ?? [];
        $metadata = collect(is_array($metadataItems) ? $metadataItems : [])
            ->filter(fn ($item) => is_array($item) && isset($item['Name']))
            ->mapWithKeys(fn ($item) => [$item['Name'] => $item['Value'] ?? null]);

        if ($resultCode === 0) {
            $receipt = $metadata->get('MpesaReceiptNumber');
            $amount = $metadata->get('Amount');
            if (!is_string($receipt) || $receipt === '' || !is_numeric($amount)
                || (int) $amount !== (int) round((float) $order->total_price)) {
                Log::warning('M-Pesa callback did not match order payment details.', [
                    'order_id' => $order->id,
                    'checkout_request_id' => $checkoutRequestId,
                ]);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $order->update([
            'payment_status' => $resultCode === 0 ? 'paid' : 'failed',
            'mpesa_receipt_number' => $metadata->get('MpesaReceiptNumber'),
            'result_code' => $resultCode,
            'result_description' => $callback['ResultDesc'] ?? null,
        ]);

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }


    /**
     * Show customer's orders
     */
    public function myOrders()
    {
        if (!session()->has('customer_id')) {
            return redirect()->route('customer.register')
                ->with('error', 'Please register first.');
        }

        $orders = Order::where('customer_id', session('customer_id'))
            ->orderByDesc('created_at')
            ->get();

        return view('orders.my_orders', compact('orders'));
        
    }
 public function destroy($id)
{
    $customerId = session('customer_id');
    abort_unless($customerId, 403);
    $order = Order::where('customer_id', $customerId)->findOrFail($id);

    if ($order->status !== 'pending' || $order->payment_status !== 'unpaid') {
        return back()->with('error', 'Only unpaid, pending orders can be deleted.');
    }

    $order->delete();

    return back()->with('success', 'Order deleted successfully.');
}

    /**
     * Admin view all orders
     */
    public function adminIndex()
    {
        $orders = Order::with('customer')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }


    /**
     * Admin mark order delivered
     */
    public function approve($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'delivered';
        $order->save();

        return back()->with('success', 'Order marked as delivered');
    }
}
