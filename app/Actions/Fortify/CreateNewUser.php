<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'nic' => ['required', 'string', 'max:20', 'unique:users,nic'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ], [
            'name.required' => 'Please enter your full name.',
            'nic.required' => 'Please enter your National Identity Card (NIC) number.',
            'nic.unique' => 'This NIC is already registered in our system.',
            'email.required' => 'Please provide a valid email address.',
            'email.email' => 'Please enter a valid email format (e.g., name@example.com).',
            'email.unique' => 'This email is already registered. Please log in instead.',
            'phone.required' => 'Please provide your contact phone number.',
            'address.required' => 'Please provide your home address.',
            'password.required' => 'Please choose a secure password.',
            'password.confirmed' => 'Password confirmation does not match.',
            'terms.accepted' => 'You must agree to the Terms of Service and Privacy Policy.',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'nic' => $input['nic'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'address' => $input['address'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
