<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(string $section)
    {
        $rows = match ($section) {
            'summary' => null,
            'businesses' => Business::with(['user', 'city', 'category'])->latest('id')->paginate(15),
            'users' => User::where('role', '!=', 'admin')->latest('id')->paginate(15),
            'services' => Service::with('business')->latest('id')->paginate(15),
            'reviews' => Review::with('business')->latest('id')->paginate(15),
            'reports' => Report::with('business')->latest('id')->paginate(15),
            'categories' => Category::withCount('businesses')->orderBy('name')->paginate(30),
            'cities' => City::withCount('businesses')->orderBy('name')->paginate(30),
            default => abort(404),
        };
        $stats = [
            'Customer' => User::where('role', 'customer')->count(), 'Penyedia' => Business::count(),
            'Menunggu verifikasi' => Business::where('status', 'pending')->count(), 'Booking' => Booking::count(),
            'Ulasan pending' => Review::where('status', 'pending')->count(),
            'Laporan terbuka' => Report::where('status', 'open')->count(),
        ];

        return view('admin.index', compact('section', 'rows', 'stats'));
    }

    public function business(Request $r, Business $business)
    {
        $business->status = $r->validate(['status' => 'required|in:pending,approved,rejected,suspended'])['status'];
        $business->save();

        return back()->with('ok', 'Status penyedia diperbarui.');
    }

    public function user(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->forceFill(['is_active' => ! $user->is_active, 'api_token' => null])->save();

        return back()->with('ok', 'Status akun diperbarui.');
    }

    /** Lupa sandi: admin membuat password sementara untuk pemilik akun. */
    public function resetPassword(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $temporary = 'Rw'.random_int(100000, 999999).Str::lower(Str::random(4));
        $user->forceFill(['password' => $temporary, 'api_token' => null])->save();

        return back()->with('ok', "Password sementara {$user->email}: $temporary");
    }

    public function service(Service $service)
    {
        $service->update(['is_active' => ! $service->is_active]);

        return back()->with('ok', 'Status layanan diperbarui.');
    }

    public function review(Request $r, Review $review)
    {
        $review->update($r->validate(['status' => 'required|in:approved,rejected']));

        return back()->with('ok', 'Ulasan dimoderasi.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();

        return back()->with('ok', 'Ulasan dihapus.');
    }

    public function report(Report $report)
    {
        $report->update(['status' => 'closed']);

        return back()->with('ok', 'Laporan ditutup.');
    }

    public function saveTaxonomy(Request $r, string $type, ?int $id = null)
    {
        $model = $this->model($type);
        $rules = ['name' => "required|string|max:60|unique:$type,name,".($id ?? 'NULL')];
        if ($type === 'cities') {
            $rules += ['latitude' => 'required|numeric|between:-11,6', 'longitude' => 'required|numeric|between:95,141'];
        }
        if ($type === 'categories') {
            $rules += ['booking_type' => 'required|in:visit,rental,session'];
        }
        $data = $r->validate($rules);
        $row = $id ? $model::findOrFail($id) : new $model;
        $row->fill($data);
        $row->slug ??= Str::slug($data['name']);
        $row->save();

        return back()->with('ok', 'Data disimpan.');
    }

    public function deleteTaxonomy(string $type, int $id)
    {
        $row = $this->model($type)::withCount('businesses')->findOrFail($id);
        if ($row->businesses_count > 0 || ($type === 'categories' && Service::where('category_id', $id)->exists())) {
            return back()->withErrors(['rule' => 'Masih dipakai, tidak bisa dihapus.']);
        }
        $row->delete();

        return back()->with('ok', 'Data dihapus.');
    }

    private function model(string $type): string
    {
        return match ($type) { 'categories' => Category::class, 'cities' => City::class, default => abort(404) };
    }
}
