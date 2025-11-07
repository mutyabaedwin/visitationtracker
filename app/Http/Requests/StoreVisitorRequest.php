<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'other_names' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'visited_first_name' => 'required|string|max:255',
            'visited_other_names' => 'required|string|max:255',
            'visited_room_number' => 'required|string|max:50',
            'time_in' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($value < '09:00') {
                        $fail('Visitors are not allowed to enter before 9:00 AM');
                    }
                },
            ],
            'accept_terms' => ['required', 'accepted'],
        ];
    }
}
