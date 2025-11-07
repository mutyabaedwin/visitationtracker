<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResidentRequest extends FormRequest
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
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'room_number' => 'required|string|max:50',
            'photo' => 'nullable|image|max:2048',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $room = $this->input('room_number');
            if (!$room) {
                return;
            }

            $query = \App\Models\Resident::where('room_number', $room);
            $routeResident = $this->route('resident');
            if ($routeResident) {
                // when updating, exclude the current resident from the count
                $count = $query->where('id', '!=', $routeResident->id)->count();
            } else {
                $count = $query->count();
            }

            if ($count >= 2) {
                $validator->errors()->add('room_number', 'This room already has the maximum of 2 occupants.');
            }
        });
    }
}
