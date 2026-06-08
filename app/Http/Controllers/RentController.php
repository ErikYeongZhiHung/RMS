<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\RentPayment;
use App\Models\RoomAssignment;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class RentController extends Controller
{
    // ================= ADMIN / STAFF VIEW =================
    public function index()
    {
        $rents = RentPayment::with('user')->latest()->get();
        return view('backend.rent.index', compact('rents'));
    }
    // ================= MARK AS PAID =================
    public function markPaid($id)
    {
        $rent = RentPayment::findOrFail($id);
        $rent->update([
            'status' => 'paid'
        ]);
        Notification::create([
            'user_id' => $rent->user_id,
            'message' => 'Your rent for ' . $rent->month . ' has been marked as PAID.',
            'link' => route('resident.rent.index'),
        ]);
        return back()->with('success', 'Rent marked as paid');
    }
    // ================= RESIDENT VIEW =================
    public function residentIndex()
    {
        $userId = auth()->id();
        $assignment = RoomAssignment::with('room')
            ->where('user_id', $userId)
            ->first();
        if (!$assignment) {
            return view('resident.rent.index', [
                'rents' => [],
                'room' => null
            ]);
        }
        $room = $assignment->room;
        $start = Carbon::parse($assignment->assigned_at)->startOfMonth();
        // $end = $assignment->end_date
        //     ? Carbon::parse($assignment->end_date)->startOfMonth()
        //     : Carbon::now()->startOfMonth();
        $endDate = $assignment->end_date
            ? Carbon::parse($assignment->end_date)
            : Carbon::now();
        $currentMonthStart = Carbon::now()->startOfMonth();
        if ($assignment->end_date && $endDate->month == now()->month && $endDate->day >= 25) {
            $end = $currentMonthStart; 
        } else {
            $end = $currentMonthStart->copy()->addMonth(); 
        }
        $months = [];
        while ($start->lt($end)) {
            $monthKey = $start->format('Y-m');
            $paid = RentPayment::where('user_id', $userId)
                ->where('month', $monthKey)
                ->first();
            $months[] = [
                'month' => $monthKey,
                'status' => $paid ? 'paid' : 'unpaid',
                'amount' => $room->monthly_rent ?? 0,
                'room_number' => $room->room_number,
                'room_type' => $room->type,
                'payment_id' => $paid->id ?? null,
            ];
            $start->addMonth();
        }
        $collection = collect($months);
        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $collection
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();
        $paginated = new LengthAwarePaginator(
            $currentItems,
            $collection->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );
        $assignment = RoomAssignment::with('room')->where('user_id', auth()->id())->first();
        $paidTotal = 0;
        $unpaidTotal = 0;
        $totalRent = 0;
        if ($assignment) {
            $room = $assignment->room;
            $start = Carbon::parse($assignment->assigned_at)->startOfMonth();
            $end = Carbon::now()->startOfMonth();
            while ($start <= $end) {
                $monthKey = $start->format('Y-m');
                $isPaid = RentPayment::where('user_id', auth()->id())->where('month', $monthKey)->exists();
                if ($isPaid) {
                    $paidTotal += $room->monthly_rent;
                } else {
                    $unpaidTotal += $room->monthly_rent;
                }
                $start->addMonth();
            }
            $totalRent = $paidTotal + $unpaidTotal;
        }
        return view('resident.rent.index', [
            'rents' => $paginated,
            'room' => $room,
            'paidTotal' => $paidTotal,
            'unpaidTotal' => $unpaidTotal,
            'totalRent' => $totalRent
        ]);
    }
    public function payNow($month)
    {
        RentPayment::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'month' => $month
            ],
            [
                'status' => 'paid',
                'amount' => 5000
            ]
        );
        Notification::create([
            'user_id' => auth()->id(),
            'message' => "Payment received for $month",
            'link' => route('resident.rent.index')
        ]);
        return back()->with('success', 'Payment successful');
    }
    // ================= HISTORY =================
   public function history(Request $request)
{
    $userId = auth()->id();

    $assignment = RoomAssignment::with('room')
        ->where('user_id', $userId)
        ->first();

    if (!$assignment) {
        return view('resident.rent.history', [
            'rents' => collect(),
            'room' => null,
            'paidTotal' => 0,
            'unpaidTotal' => 0,
            'totalRent' => 0
        ]);
    }

    $room = $assignment->room;

    $start = Carbon::parse($assignment->assigned_at)->startOfMonth();
    $end = Carbon::now()->startOfMonth();

    $paidTotal = 0;
    $unpaidTotal = 0;

    $months = [];

    while ($start <= $end) {

        $monthKey = $start->format('Y-m');

        $paid = RentPayment::where('user_id', $userId)
            ->where('month', $monthKey)
            ->first();

        $amount = $room->monthly_rent ?? 0;

        if ($paid) {
            $paidTotal += $amount;
        } else {
            $unpaidTotal += $amount;
        }

        $months[] = (object)[
            'month' => $monthKey,
            'amount' => $amount,
            'status' => $paid ? 'paid' : 'unpaid',
            'paid_at' => $paid->updated_at ?? null,
        ];

        $start->addMonth();
    }

    $totalRent = $paidTotal + $unpaidTotal;

    // pagination
    $collection = collect($months);

    if ($request->status) {
        $collection = $collection->where('status', $request->status);
    }

    if ($request->start_date && $request->end_date) {
        $collection = $collection->filter(function ($item) use ($request) {
            return $item->month >= $request->start_date &&
                   $item->month <= $request->end_date;
        });
    }

    $perPage = 12;
    $page = LengthAwarePaginator::resolveCurrentPage();

    $items = $collection->slice(($page - 1) * $perPage, $perPage)->values();

    $paginated = new LengthAwarePaginator(
        $items,
        $collection->count(),
        $perPage,
        $page,
        [
            'path' => request()->url(),
            'query' => request()->query()
        ]
    );

    return view('resident.rent.history', [
        'rents' => $paginated,
        'room' => $room,
        'paidTotal' => $paidTotal,
        'unpaidTotal' => $unpaidTotal,
        'totalRent' => $totalRent
    ]);
}
    // stripe
    public function createStripeSession(Request $request)
    {
        $month = $request->month;
        $assignment = RoomAssignment::with('room')
            ->where('user_id', auth()->id())
            ->first();
        $amount = $assignment->room->monthly_rent ?? 0;
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'myr',
                        'product_data' => [
                            'name' => 'Rent Payment - ' . $month,
                        ],
                        'unit_amount' => $amount * 100,
                    ],
                    'quantity' => 1,
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('resident.rent.success', ['month' => $month]),
            'cancel_url' => route('resident.rent.cancel'),
        ]);
        return redirect($session->url);
    }
    public function stripeSuccess(Request $request)
    {
        $month = $request->month;
        $user = auth()->user();
        $roomNumber = auth()->user()->roomAssignment->room->room_number ?? 'Unassigned Room';
        RentPayment::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'month' => $month
            ],
            [
                'status' => 'paid',
                'amount' => auth()->user()->roomAssignment->room->monthly_rent,
                'paid_at' => now(),
                'payment_type' => 'card',
            ]
        );
        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Rent Payment Successful',
            'message' => "Rent payment successful for $month via Card",
            'link' => route('resident.rent.index')
        ]);
        $adminsAndStaff = User::whereIn('role', ['admin', 'staff'])->get();
        foreach ($adminsAndStaff as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Rent Payment',
                'message' => $user->first_name . " paid rent for Room " . ($roomNumber ?: 'Unassigned Room') . " for $month via Card",
                'link' => route('admin.rent.index') // change if needed
            ]);
        }
        return redirect()->route('resident.rent.index')
            ->with('success', 'Payment successful');
    }
    public function stripeCancel()
    {
        return redirect()->route('resident.rent.index')
            ->with('error', 'Payment was cancelled.');
    }













    // TNG payment 


public function handleTngWebhook(Request $request)
{
    // Verify webhook signature
    $signature = $request->header('X-TNG-Signature');
    $payload = $request->getContent();
    
    // Verify signature (implement based on TNG documentation)
    // $expectedSignature = hash_hmac('sha256', $payload, env('TNG_WEBHOOK_SECRET'));
    
    // Process webhook data
    $data = $request->json()->all();
    
    if ($data['event'] === 'payment.success') {
        return $this->verifyTngPayment(new Request([
            'payment_id' => $data['order_id'],
            'status' => 'success',
            'transaction_ref' => $data['transaction_id']
        ]));
    }
    
    return response()->json(['status' => 'ok']);
}

  /**
     * Create Touch 'n Go payment session
     */
    public function createTngSession(Request $request)
    {
        $month = $request->month;
        $assignment = RoomAssignment::with('room')
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$assignment) {
            return redirect()->route('resident.rent.index')
                ->with('error', 'Room assignment not found.');
        }
        
        $amount = $assignment->room->monthly_rent ?? 0;
        
        // Generate unique payment ID
        $paymentId = Str::uuid()->toString();
        
        // Create pending payment record
        $rentPayment = RentPayment::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'month' => $month
            ],
            [
                'status' => 'pending',
                'amount' => $amount,
                'payment_type' => 'tng',
                'transaction_id' => $paymentId,
                'paid_at' => null,
            ]
        );
        
        // Store payment ID in session for verification
        session(['tng_payment_id' => $paymentId]);
        
        // Redirect to QR code page
        return redirect()->route('resident.rent.tng.qr', ['paymentId' => $paymentId]);
    }
    
    /**
     * Generate and display TNG QR code
     */
    public function showTngQR($paymentId)
    {
        $payment = RentPayment::where('transaction_id', $paymentId)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$payment) {
            return redirect()->route('resident.rent.index')
                ->with('error', 'Invalid payment session.');
        }
        
        // Generate payment data for QR
        // Format: TNGPAY|AMOUNT|ORDERID|DESCRIPTION
        $paymentData = json_encode([
            'merchant_id' => env('TNG_MERCHANT_ID', 'YOUR_MERCHANT_ID'),
            'amount' => $payment->amount,
            'order_id' => $paymentId,
            'description' => "Rent Payment - {$payment->month}",
            'currency' => 'MYR'
        ]);
        
        // Generate QR code with payment data
        $qrCode = QrCode::size(250)->generate($paymentData);
        
        return view('resident.rent.tng-qr', [
            'qrCode' => $qrCode,
            'amount' => $payment->amount,
            'month' => $payment->month,
            'paymentId' => $paymentId
        ]);
    }
    
    /**
     * Verify TNG payment (webhook endpoint)
     * In production, this should be called by TNG webhook
     */
    public function verifyTngPayment(Request $request)
    {
        // This endpoint would be called by TNG webhook
        // For demo purposes, we'll accept a POST request with payment ID
        
        $validated = $request->validate([
            'payment_id' => 'required|string',
            'status' => 'required|in:success,failed',
            'transaction_ref' => 'nullable|string'
        ]);
        
        $payment = RentPayment::where('transaction_id', $validated['payment_id'])
            ->where('status', 'pending')
            ->first();
        
        if (!$payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }
        
        if ($validated['status'] === 'success') {
            // Mark payment as completed
            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'transaction_id' => $validated['transaction_ref'] ?? $payment->transaction_id
            ]);
            
            // Create notification for resident
            Notification::create([
                'user_id' => $payment->user_id,
                'title' => 'Rent Payment Successful',
                'message' => "Rent payment successful for {$payment->month} via Touch 'n Go",
                'link' => route('resident.rent.index')
            ]);
            
            // Create notification for admin/staff
            $user = User::find($payment->user_id);
            $roomNumber = $user->roomAssignment->room->room_number ?? 'Unassigned Room';
            $adminsAndStaff = User::whereIn('role', ['admin', 'staff'])->get();
            
            foreach ($adminsAndStaff as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'New Rent Payment',
                    'message' => $user->first_name . " paid rent for Room {$roomNumber} for {$payment->month} via Touch 'n Go",
                    'link' => route('admin.rent.index')
                ]);
            }
            
            return response()->json(['status' => 'success']);
        }
        
        $payment->update(['status' => 'failed']);
        return response()->json(['status' => 'failed']);
    }
    
    /**
     * Check TNG payment status
     */
    public function checkTngStatus($paymentId)
    {
        $payment = RentPayment::where('transaction_id', $paymentId)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$payment) {
            return response()->json(['status' => 'not_found']);
        }
        
        return response()->json([
            'status' => $payment->status,
            'paid_at' => $payment->paid_at
        ]);
    }














    // Paypal
    public function createPaypalPayment(Request $request)
    {
        $month = $request->month;
        $assignment = RoomAssignment::with('room')
            ->where('user_id', auth()->id())
            ->first();
        if (!$assignment) {
            return back()->with('error', 'No room assigned');
        }
        $amount = $assignment->room->monthly_rent ?? 0;
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        if (!$token || !isset($token['access_token'])) {
            return back()->with('error', 'PayPal authentication failed');
        }
        $provider->setAccessToken($token);
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($amount, 2, '.', '')
                    ]
                ]
            ],
            "application_context" => [
                "return_url" => route('resident.rent.paypal.success', ['month' => $month]),
                "cancel_url" => route('resident.rent.paypal.cancel'),
            ]
        ]);
        if (!isset($response['links'])) {
            return back()->with('error', 'PayPal order creation failed');
        }
        foreach ($response['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect()->away($link['href']);
            }
        }
        return back()->with('error', 'PayPal redirect failed');
    }
    public function paypalSuccess(Request $request)
    {
        $month = $request->month;
        $user = auth()->user();
        $roomNumber = auth()->user()->roomAssignment->room->room_number ?? 'Unassigned Room';
        if (!$month) {
            return redirect()->route('resident.rent.index')
                ->with('error', 'Month missing in PayPal response');
        }
        RentPayment::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'month' => $month
            ],
            [
                'status' => 'paid',
                'amount' => auth()->user()->roomAssignment->room->monthly_rent,
                'paid_at' => now(),
                'payment_type' => 'paypal',
            ]
        );
        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Rent Payment Successful',
            'message' => "PayPal payment successful for $month",
            'link' => route('resident.rent.index')
        ]);
        $adminsAndStaff = User::whereIn('role', ['admin', 'staff'])->get();
        foreach ($adminsAndStaff as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Rent Payment',
                'message' => $user->first_name . " paid rent for Room " . ($roomNumber ?: 'Unassigned Room') . " for $month via PayPal",
                'link' => route('admin.rent.index')
            ]);
        }
        return redirect()->route('resident.rent.index')
            ->with('success', 'PayPal Payment successful');
    }
    public function paypalCancel()
    {
        return redirect()->route('resident.rent.index')
            ->with('error', 'Payment cancelled');
    }
}