<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;

class CustomUserProvider extends EloquentUserProvider
{
    /**
     * Validate a user against the given credentials.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @param  array  $credentials
     * @return bool
     */
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // If we have a login field, determine if it's an email or user_id
        if (isset($credentials['login'])) {
            $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'user_id';
            $credentials[$field] = $credentials['login'];
            unset($credentials['login']);
        }

        $plain = $credentials['password'];

        return $this->hasher->check($plain, $user->getAuthPassword());
    }

    /**
     * Retrieve a user by the given credentials.
     *
     * @param  array  $credentials
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function retrieveByCredentials(array $credentials)
    {
        if (
            empty($credentials) ||
            (count($credentials) === 1 &&
                array_key_exists('password', $credentials))
        ) {
            return null;
        }

        // If we have a login field, determine if it's an email or user_id
        if (isset($credentials['login'])) {
            $loginValue = $credentials['login'];

            if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
                return User::where('email', $loginValue)->first();
            } else {
                return User::where('user_id', $loginValue)->first();
            }
        }

        // Otherwise use the parent method
        return parent::retrieveByCredentials($credentials);
    }
}
