<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
        {
            return [
                'school_class_id' => 'required|exists:school_classes,id',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',

                'email' => [
                    'required',
                    'email',
                    Rule::unique('students', 'email')
                        ->ignore($this->route('student')),
                ],

                'date_of_birth' => 'required|date',
                'gender' => 'nullable|string',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
            ];
        }

    public function messages(): array
        {
            return [
                'first_name.required' => 'Please enter the student\'s first name.',
                'last_name.required' => 'Please enter the student\'s last name.',
                'email.unique' => 'This email address is already registered.',
                'school_class_id.exists' => 'The selected school class does not exist.',
                'email.required' => 'Please enter an email address.',
                'email.email' => 'Please enter a valid email address.',
            ];
        }

        public function attributes(): array
        {
            return [
                'school_class_id' => 'school class',
                'first_name' => 'first name',
                'last_name' => 'last name',
                'date_of_birth' => 'date of birth',
            ];
        }    
}
