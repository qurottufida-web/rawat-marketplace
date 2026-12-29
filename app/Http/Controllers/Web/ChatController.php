<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

/** Chat pelanggan - penyedia. Tanpa WebSocket: halaman mengecek pesan baru berkala. */
class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $threads = Message::for($user)->with(['business', 'customer'])->latest('id')->limit(500)->get()
            ->groupBy(fn ($m) => $m->business_id.'-'.$m->customer_id);

        return view('chat.index', ['threads' => $threads, 'me' => $user]);
    }

    public function show(Request $request, Business $business, User $customer)
    {
        $this->guard($request->user(), $business, $customer);

        return view('chat.show', ['business' => $business, 'customer' => $customer,
            'messages' => $this->fetch($request->user(), $business, $customer, 0)]);
    }

    public function poll(Request $request, Business $business, User $customer)
    {
        $this->guard($request->user(), $business, $customer);

        return response()->json(['success' => true,
            'data' => $this->fetch($request->user(), $business, $customer, (int) $request->query('after'))]);
    }

    public function send(Request $request, Business $business, User $customer)
    {
        $this->guard($request->user(), $business, $customer);
        $data = $request->validate(['body' => 'required|string|max:1000']);
        Message::create(['business_id' => $business->id, 'customer_id' => $customer->id,
            'sender_id' => $request->user()->id, 'body' => $data['body']]);

        return $request->expectsJson()
            ? response()->json(['success' => true], 201)
            : back();
    }

    /** Hanya pelanggan pemilik percakapan dan pemilik usaha yang boleh membuka. */
    private function guard(User $user, Business $business, User $customer): void
    {
        abort_unless($customer->role === 'customer', 404);
        abort_unless($user->id === $customer->id || $user->id === $business->user_id, 403);
    }

    private function fetch(User $me, Business $business, User $customer, int $after): array
    {
        $query = Message::where('business_id', $business->id)->where('customer_id', $customer->id);
        (clone $query)->where('sender_id', '!=', $me->id)->whereNull('read_at')->update(['read_at' => now()]);

        return $query->where('id', '>', $after)->latest('id')->limit(200)->get()->reverse()->values()
            ->map(fn ($m) => ['id' => $m->id, 'mine' => $m->sender_id === $me->id, 'body' => $m->body,
                'time' => $m->created_at->format('d/m H:i')])->all();
    }
}
