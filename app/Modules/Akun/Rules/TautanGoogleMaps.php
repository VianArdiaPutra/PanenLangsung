<?php

namespace App\Modules\Akun\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Hanya menerima tautan dari domain Google Maps, bukan sembarang situs. */
class TautanGoogleMaps implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));

        if (! preg_match('/(^|\.)(google\.com|google\.co\.id|goo\.gl)$/', $host)) {
            $fail('Gunakan tautan yang disalin dari Google Maps.');
        }
    }
}
