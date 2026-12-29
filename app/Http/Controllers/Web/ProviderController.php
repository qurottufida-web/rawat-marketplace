<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProviderController extends Controller
{
    public function profile(Request $request)
    {
        $data = $request->validate([
            'district' => 'required|in:'.implode(',', Business::DISTRICTS),
            'name' => 'required|string|min:3|max:100', 'city_id' => 'required|exists:cities,id',
            'category_id' => 'required|exists:categories,id', 'description' => 'required|string|min:20|max:1000',
            'address' => 'required|string|max:255', 'latitude' => 'required|numeric|between:-11,6',
            'longitude' => 'required|numeric|between:95,141', 'whatsapp' => ['required', 'regex:/^628\d{7,12}$/'],
            'open_time' => 'required|date_format:H:i', 'close_time' => 'required|date_format:H:i|after:open_time',
            'open_days' => 'required|array|min:1', 'open_days.*' => 'integer|between:1,7',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);
        $business = $request->user()->business ?? new Business;
        $business->fill(collect($data)->except('photo')->all());

        if (! $business->exists) {
            $business->user_id = $request->user()->id;
            $business->slug = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
            $business->status = 'pending';
        } elseif ($business->status === 'rejected') {
            $business->status = 'pending'; // ajukan ulang
        }

        // Tanpa symlink: foto disimpan langsung di public/uploads dengan nama acak.
        if ($file = $request->file('photo')) {
            $name = Str::random(24).'.'.$file->extension();
            $file->move(public_path('uploads'), $name);
            $business->photo = 'uploads/'.$name;
        }
        $business->save();

        return back()->with('ok', 'Profil disimpan.'.($business->status === 'pending' ? ' Menunggu verifikasi admin.' : ''));
    }

    public function storeService(Request $request)
    {
        $business = $request->user()->business;
        abort_unless($business, 403);
        $business->services()->create($this->serviceData($request) + ['category_id' => $business->category_id]);

        return back()->with('ok', 'Layanan ditambahkan.');
    }

    public function updateService(Request $request, int $id)
    {
        $this->own($request, $id)->update($this->serviceData($request) + ['is_active' => $request->boolean('is_active')]);

        return back()->with('ok', 'Layanan diperbarui.');
    }

    public function destroyService(Request $request, int $id)
    {
        $service = $this->own($request, $id);
        // Riwayat booking tetap utuh: layanan yang pernah dipesan hanya dinonaktifkan.
        \App\Models\Booking::where('service_id', $id)->exists() ? $service->update(['is_active' => false]) : $service->delete();

        return back()->with('ok', 'Layanan dihapus/dinonaktifkan.');
    }

    /** Kepemilikan: layanan penyedia lain menghasilkan 404. */
    private function own(Request $request, int $id)
    {
        abort_unless($request->user()->business, 403);

        return $request->user()->business->services()->findOrFail($id);
    }

    private function serviceData(Request $request): array
    {
        return array_filter($request->validate([
            'name' => 'required|string|min:3|max:100', 'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:1000|max:100000000', 'duration_minutes' => 'nullable|integer|between:30,480', 'stock' => 'nullable|integer|between:1,500',
        ]), fn ($v, $k) => $v !== null || $k === 'description', ARRAY_FILTER_USE_BOTH);
    }
}
