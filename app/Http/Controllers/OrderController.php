<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Services\DarajaService;
use Illuminate\Support\Facades\Log;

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

        $products = [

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
        ];

        return view('orders.create', compact('products'));
    }


    /**
     * Store order
     */
    public function store(Request $request, DarajaService $daraja)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.quantity' => 'required|integer|min:0',
        ]);

        if (!session()->has('customer_id')) {
            return redirect()->route('customer.register')
                ->with('error', 'Please register first.');
        }

        $items = [];
        $total_price = 0;

        foreach ($request->products as $product) {

            if ($product['quantity'] > 0) {
                $subtotal = $product['price'] * $product['quantity'];

                $items[] = [
                    'name' => $product['name'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                    'subtotal' => $subtotal,
                ];

                $total_price += $subtotal;
            }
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

        try {
            $response = $daraja->stkPush(
                session('phone_number'),
                $total_price,
                'Order-' . $order->id,
                'Migua order payment'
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
        $checkoutRequestId = $callback['CheckoutRequestID'] ?? null;

        if (!$checkoutRequestId) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $order = Order::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$order) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $resultCode = (int) ($callback['ResultCode'] ?? 1);
        $metadata = collect($callback['CallbackMetadata']['Item'] ?? [])
            ->mapWithKeys(fn ($item) => [$item['Name'] => $item['Value'] ?? null]);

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
    $order = Order::findOrFail($id);

    // Optional: only allow deletion if status is pending
    if ($order->status !== 'pending') {
        return back()->with('error', 'Delivered orders cannot be deleted.');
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