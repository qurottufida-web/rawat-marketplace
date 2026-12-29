<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/** C2: validasi server, aturannya mengikuti jenis layanan. Dipakai web dan API. */
class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $last = 'before_or_equal:'.now()->addDays(60)->toDateString();
        $date = ['required', 'date_format:Y-m-d', 'after_or_equal:today', $last];
        $time = ['required', 'date_format:H:i'];
        $type = Service::with('category')->find((int) $this->input('service_id'))?->type() ?? 'visit';

        return [
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ] + match ($type) {
            'rental' => [
                'start_date' => $date,
                'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date', $last],
                'quantity' => ['required', 'integer', 'between:1,50'],
            ],
            'session' => ['date' => $date, 'time' => $time, 'hours' => ['required', 'integer', 'between:1,8']],
            default => ['date' => $date, 'time' => $time, 'issue' => ['required', 'string', 'min:5', 'max:150']],
        };
    }
}
