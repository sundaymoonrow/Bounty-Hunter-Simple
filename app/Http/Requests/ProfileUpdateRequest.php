<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
     {
         return [
             'name' => ['required', 'string', 'max:255'],
             'email' => [
                 'required',
                 'string',
                 'lowercase',
                 'email',
                 'max:255',
                 Rule::unique(User::class)->ignore($this->user()->id),
             ],
            'no_wa' => ['required', 'regex:/^62\d{8,13}$/'],
         ];
     }

    protected function prepareForValidation(): void
    {
        $angka = preg_replace('/\D+/', '', (string) $this->input('no_wa'));

        $this->merge([
            'no_wa' => str_starts_with($angka, '0') ? '62'.substr($angka, 1) : $angka,
        ]);
    }
}
