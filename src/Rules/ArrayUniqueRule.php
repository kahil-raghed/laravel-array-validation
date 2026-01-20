<?php

namespace LaravelArrayValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\DatabaseRule;

class ArrayUniqueRule implements ValidationRule
{
    use DatabaseRule;
    /**
     * Run the validation rule.
     */

    protected $ignore = null;



    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!\is_array($value)) {
            $fail(__('array-validation::validation.array', ['attribute' => $attribute]));
            return;
        }

        $query = DB::table($this->table)
            ->whereIn($this->column, $value);
        
        if ($this->ignore) {
            $query->whereNotIn($this->column, (array) $this->ignore);
        }
        $callbacks = $this->queryCallbacks();

        foreach ($callbacks as $callback) {
            $callback($query);
        }

        $query->limit(1);

        $count = $query->count();
        if ($count > 0) {
            $fail(__('array-validation::validation.unique', ['attribute' => $attribute]));
        }
    }
}