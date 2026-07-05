<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckUsername implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        
        if($value !=="MyAdminPage"){
            $fail("Username must be Admin");
        }
    }
}

