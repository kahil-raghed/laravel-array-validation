<?php

namespace LaravelArrayValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\DatabaseRule;

class ArrayExistsRule implements ValidationRule
{
    use DatabaseRule;
    /**
     * Run the validation rule.
     */

    protected $ignore = null;

    public function ignore($ignore)
    {
        if (!\is_array($ignore) && $ignore !== null) {
            $ignore = [$ignore];
        }
        $this->ignore = $ignore;
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!\is_array($value)) {
            $fail(__('array-validation::validation.array', ['attribute' => $attribute]));
            return;
        }

        $query = DB::table($this->table)
            ->whereIn($this->column, $value)
            ->when($this->ignore, function ($query) {
                $query->whereNotIn($this->column, (array) $this->ignore);
            });

        $callbacks = $this->queryCallbacks();

        foreach ($callbacks as $callback) {
            $callback($query);
        }

        $count = $query->count();
        if ($count < sizeof($value)) {
            $fail(__('array-validation::validation.exists', ['attribute' => $attribute]));
        }
    }
}