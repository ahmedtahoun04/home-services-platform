<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Only active services can be booked.
            'service_id'   => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'booking_date' => ['required', 'date', 'after_or_equal:today', function ($attribute, $value, $fail) {
                $date = Carbon::parse($value, 'Europe/Istanbul')->toDateString();
                $time = $this->input('booking_time');
                if (is_string($time) && in_array($time, ['09:00 AM', '10:30 AM', '12:00 PM', '01:30 PM', '03:00 PM', '04:30 PM'], true)) {
                    $appointment = Carbon::createFromFormat('Y-m-d h:i A', $date.' '.$time, 'Europe/Istanbul');
                    if ($appointment->lessThanOrEqualTo(now('Europe/Istanbul'))) {
                        $fail('Please choose a future appointment time.');
                    }
                }
            }],
            'booking_time' => ['required', 'string', Rule::in(['09:00 AM', '10:30 AM', '12:00 PM', '01:30 PM', '03:00 PM', '04:30 PM'])],
            'district' => ['required', 'string', Rule::in(["Adalar","Arnavutköy","Ataşehir","Avcılar","Bağcılar","Bahçelievler","Bakırköy","Başakşehir","Bayrampaşa","Beşiktaş","Beykoz","Beylikdüzü","Beyoğlu","Büyükçekmece","Çatalca","Çekmeköy","Esenler","Esenyurt","Eyüpsultan","Fatih","Gaziosmanpaşa","Güngören","Kadıköy","Kağıthane","Kartal","Küçükçekmece","Maltepe","Pendik","Sancaktepe","Sarıyer","Silivri","Şile","Şişli","Sultanbeyli","Sultangazi","Tuzla","Ümraniye","Üsküdar","Zeytinburnu"])],
            'address'      => ['required', 'string', 'max:220'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ];
    }
}
