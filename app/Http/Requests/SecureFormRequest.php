<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class SecureFormRequest extends FormRequest
{
    /**
     * Get common security validation rules.
     *
     * @return array
     */
    protected function getSecurityRules(): array
    {
        return [
            // Prevent XSS in text fields
            'name' => ['string', 'max:255', 'regex:/^[a-zA-Z0-9\s\-_\.]+$/'],
            'title' => ['string', 'max:255', 'regex:/^[a-zA-Z0-9\s\-_\.]+$/'],
            'description' => ['string', 'max:5000'],
            
            // Email validation
            'email' => ['email:rfc,dns', 'max:255'],
            
            // Password validation
            'password' => [
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).*$/',
            ],
            
            // File upload validation
            'image' => [
                'file',
                'mimes:jpeg,jpg,png,gif',
                'max:2048', // 2MB
            ],
            
            'document' => [
                'file',
                'mimes:pdf,doc,docx',
                'max:5120', // 5MB
            ],
            
            // URL validation
            'url' => ['url', 'max:2048'],
            
            // Phone number validation
            'phone' => ['string', 'regex:/^[\+]?[1-9][\d]{0,15}$/'],
            
            // Numeric validations
            'price' => ['numeric', 'min:0', 'max:999999.99'],
            'quantity' => ['integer', 'min:0', 'max:9999'],
            
            // Date validations
            'date' => ['date', 'after_or_equal:today'],
            'birth_date' => ['date', 'before:today', 'after:1900-01-01'],
        ];
    }

    /**
     * Get sanitized input data.
     *
     * @param array $keys
     * @return array
     */
    public function getSanitizedInput(array $keys = null): array
    {
        $input = $keys ? $this->only($keys) : $this->all();
        
        return array_map(function ($value) {
            if (is_string($value)) {
                // Remove potentially dangerous characters
                $value = strip_tags($value);
                $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                $value = trim($value);
            }
            return $value;
        }, $input);
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Trim whitespace from all string inputs
        $input = $this->all();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                $value = trim($value);
            }
        });
        
        $this->replace($input);
    }

    /**
     * Get custom validation messages.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'The name field contains invalid characters.',
            'title.regex' => 'The title field contains invalid characters.',
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, and one number.',
            'phone.regex' => 'The phone number format is invalid.',
            'image.mimes' => 'The image must be a file of type: jpeg, jpg, png, gif.',
            'document.mimes' => 'The document must be a file of type: pdf, doc, docx.',
            'email.email' => 'The email must be a valid email address.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation($validator): void
    {
        // Log validation failures for security monitoring
        logger()->warning('Form validation failed', [
            'url' => $this->url(),
            'method' => $this->method(),
            'ip' => $this->ip(),
            'user_agent' => $this->userAgent(),
            'user_id' => auth()->id(),
            'errors' => $validator->errors()->toArray(),
        ]);

        parent::failedValidation($validator);
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Additional security checks
            $this->checkForSqlInjection($validator);
            $this->checkForXssAttempts($validator);
        });
    }

    /**
     * Check for potential SQL injection attempts.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function checkForSqlInjection($validator): void
    {
        $sqlPatterns = [
            '/(\bUNION\b|\bSELECT\b|\bINSERT\b|\bUPDATE\b|\bDELETE\b|\bDROP\b)/i',
            '/(\bOR\b\s+\d+\s*=\s*\d+|\bAND\b\s+\d+\s*=\s*\d+)/i',
            '/(\'|\"|;|--|\*|\|)/i',
        ];

        foreach ($this->all() as $key => $value) {
            if (is_string($value)) {
                foreach ($sqlPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $validator->errors()->add($key, 'Invalid input detected.');
                        logger()->alert('Potential SQL injection attempt', [
                            'field' => $key,
                            'value' => $value,
                            'ip' => $this->ip(),
                            'user_agent' => $this->userAgent(),
                        ]);
                        break;
                    }
                }
            }
        }
    }

    /**
     * Check for potential XSS attempts.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function checkForXssAttempts($validator): void
    {
        $xssPatterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi',
            '/<iframe\b[^<]*(?:(?!<\/iframe>)<[^<]*)*<\/iframe>/mi',
            '/javascript:/i',
            '/on\w+\s*=/i',
        ];

        foreach ($this->all() as $key => $value) {
            if (is_string($value)) {
                foreach ($xssPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $validator->errors()->add($key, 'Invalid input detected.');
                        logger()->alert('Potential XSS attempt', [
                            'field' => $key,
                            'value' => $value,
                            'ip' => $this->ip(),
                            'user_agent' => $this->userAgent(),
                        ]);
                        break;
                    }
                }
            }
        }
    }
}