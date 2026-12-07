<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthValidation
{
    /**
     * Validate login credentials input with user-friendly messages.
     *
     * @throws ValidationException
     */
    public static function validateLogin(Request $request, string $authForm = 'login'): array
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'string', 'max:255', 'email:rfc'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required'    => 'Please enter your email address.',
            'email.email'       => 'Please enter a valid email address.',
            'email.max'         => 'Email address must not exceed 255 characters.',
            'password.required' => 'Please enter your password.',
            'password.max'      => 'Password must not exceed 255 characters.',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('auth_tab', $authForm);
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * Validate organizer registration input with user-friendly messages.
     *
     * @throws ValidationException
     */
    public static function validateRegister(Request $request): array
    {
        $phone = trim((string) $request->input('phone', ''));
        $position = trim((string) $request->input('position', ''));

        $request->merge([
            'first_name'   => preg_replace('/\s+/', ' ', trim((string) $request->input('first_name', ''))),
            'last_name'    => preg_replace('/\s+/', ' ', trim((string) $request->input('last_name', ''))),
            'email'        => strtolower(trim((string) $request->input('email', ''))),
            'phone'        => $phone === '' ? null : $phone,
            'organization' => preg_replace('/\s+/', ' ', trim((string) $request->input('organization', ''))),
            'position'     => $position === '' ? null : $position,
        ]);

        $validator = Validator::make($request->all(), [
            'first_name'            => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\.\-]+$/u'],
            'last_name'             => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'\.\-]+$/u'],
            'email'                 => ['required', 'string', 'max:255', 'email:rfc', 'unique:users,email'],
            'phone'                 => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'organization'          => ['required', 'string', 'min:2', 'max:255'],
            'position'              => ['nullable', 'string', 'max:120'],
            'password'              => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $pwd = (string) $value;
                    if (preg_match('/\s/', $pwd)) {
                        $fail('Password cannot contain spaces.');
                        return;
                    }
                    if (!preg_match('/[A-Z]/', $pwd)) {
                        $fail('Password must include at least one uppercase letter.');
                        return;
                    }
                    if (!preg_match('/[a-z]/', $pwd)) {
                        $fail('Password must include at least one lowercase letter.');
                        return;
                    }
                    if (!preg_match('/[0-9]/', $pwd)) {
                        $fail('Password must include at least one number.');
                        return;
                    }
                },
            ],
            'password_confirmation' => ['required', 'string'],
            'terms'                 => ['accepted'],
        ], [
            'first_name.required'            => 'Please enter your first name.',
            'first_name.min'                 => 'First name must be at least 2 characters.',
            'first_name.max'                 => 'First name must not exceed 100 characters.',
            'first_name.regex'               => 'First name may only contain letters, spaces, hyphens, or periods.',
            'last_name.required'             => 'Please enter your last name.',
            'last_name.min'                  => 'Last name must be at least 2 characters.',
            'last_name.max'                  => 'Last name must not exceed 100 characters.',
            'last_name.regex'                => 'Last name may only contain letters, spaces, hyphens, or periods.',
            'email.required'                 => 'Please enter your email address.',
            'email.email'                    => 'Please enter a valid email address.',
            'email.max'                      => 'Email address must not exceed 255 characters.',
            'email.unique'                   => 'This email address is already registered. Please sign in instead.',
            'phone.max'                      => 'Contact number must not exceed 30 characters.',
            'phone.regex'                    => 'Please enter a valid contact number (7 to 20 digits).',
            'organization.required'          => 'Please enter your organization or office.',
            'organization.min'               => 'Organization name must be at least 2 characters.',
            'organization.max'               => 'Organization name must not exceed 255 characters.',
            'position.max'                   => 'Position must not exceed 120 characters.',
            'password.required'              => 'Please enter a password.',
            'password.min'                   => 'Password must be at least 8 characters.',
            'password.max'                   => 'Password must not exceed 255 characters.',
            'password.confirmed'             => 'Passwords do not match. Please try again.',
            'password_confirmation.required' => 'Please confirm your password.',
            'terms.accepted'                 => 'Please agree to the scheduling verification terms to continue.',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('auth_tab', 'register');
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * Authenticate user record and return specific, actionable error metadata on failure.
     *
     * @param  array<int, string>|null  $allowedRoles
     * @return array{ok: true, user: object}|array{ok: false, field: string, message: string, reason: string}
     */
    public static function attemptAccountLookup(string $email, string $password, ?array $allowedRoles = null): array
    {
        $user = DB::table('users')
            ->where('email', $email)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user)) {
            return [
                'ok'      => false,
                'field'   => 'email',
                'message' => 'No account found with this email address.',
                'reason'  => 'not_found',
            ];
        }

        if ($allowedRoles !== null && !in_array($user->role ?? '', $allowedRoles, true)) {
            return [
                'ok'      => false,
                'field'   => 'email',
                'message' => 'Invalid email or password.',
                'reason'  => 'role_mismatch',
            ];
        }

        if (!isset($user->password) || !Hash::check($password, $user->password)) {
            return [
                'ok'      => false,
                'field'   => 'password',
                'message' => 'Incorrect password. Please try again.',
                'reason'  => 'wrong_password',
            ];
        }

        if (empty($user->is_active)) {
            return [
                'ok'      => false,
                'field'   => 'email',
                'message' => 'Your account has been deactivated.',
                'reason'  => 'inactive',
            ];
        }

        return [
            'ok'   => true,
            'user' => $user,
        ];
    }
}
