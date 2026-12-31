<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonorFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function getRedirectUrl(): string
    {
        return route('donate').'#donor-feedback';
    }

    protected function prepareForValidation(): void
    {
        $tributeType = $this->filled('tribute_type')
            ? strtolower(trim((string) $this->input('tribute_type')))
            : null;

        $amount = $this->input('donation_amount');
        if (is_string($amount)) {
            $amount = str_replace([',', ' '], '', trim($amount));
            if ($amount === '') {
                $amount = null;
            }
        }

        $this->merge([
            'donor_name' => $this->filled('donor_name') ? trim((string) $this->input('donor_name')) : null,
            'donor_email' => $this->filled('donor_email') ? strtolower(trim((string) $this->input('donor_email'))) : null,
            'donation_amount' => $amount,
            'currency' => $this->filled('currency') ? strtoupper(trim((string) $this->input('currency'))) : 'PKR',
            'note' => is_string($this->input('note')) ? trim($this->input('note')) : $this->input('note'),
            'post_amount' => $this->boolean('post_amount'),
            'post_name' => $this->boolean('post_name'),
            'tribute_type' => $tributeType,
            'honoree_name' => $this->filled('honoree_name') ? trim((string) $this->input('honoree_name')) : null,
            'honoree_relationship' => $this->filled('honoree_relationship') ? trim((string) $this->input('honoree_relationship')) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'donor_name' => ['nullable', 'string', 'max:150'],
            'donor_email' => ['nullable', 'string', 'email:filter', 'max:150'],
            'donation_amount' => ['nullable', 'numeric', 'min:1', 'max:999999999.99'],
            'currency' => ['nullable', 'string', Rule::in(['PKR', 'USD', 'GBP', 'EUR'])],
            'note' => ['required', 'string', 'max:150'],
            'post_amount' => ['boolean'],
            'post_name' => ['boolean'],
            'tribute_type' => ['nullable', 'string', Rule::in(['honor', 'remember'])],
            'honoree_name' => ['nullable', 'string', 'max:150', 'required_with:tribute_type'],
            'honoree_relationship' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'note.required' => 'Please write a public note for the Donor Scroll.',
            'note.max' => 'Your note for the Donor Scroll may not exceed 150 characters.',
            'donor_email.email' => 'Please enter a valid email address.',
            'donation_amount.numeric' => 'Please enter a valid donation amount.',
            'donation_amount.min' => 'Donation amount must be at least 1.',
            'tribute_type.in' => 'Please choose Honor or Remember for your tribute.',
            'honoree_name.required_with' => 'Please enter whom you want to recognize.',
        ];
    }
}
