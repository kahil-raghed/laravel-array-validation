<?php

namespace LaravelArrayValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\DatabaseRule;
use Ramsey\Collection\Set;

class ArrayInRule implements ValidationRule
{

    protected $key = null;
    protected $allowedValues = [];

    public function __construct($values, $key = null)
    {
        $this->key = $key;
        $this->allowedValues = $values;
    }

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

        $values = $value;
        if ($this->key) {
            $values = array_map(function ($item) {
                return $item[$this->key];
            }, $value);
        }

        $valuesSet = new Set('mixed', $values);

        foreach ($value as $item) {
            if (!$valuesSet->contains($item)) {
                $fail(__('array-validation::validation.in', ['attribute' => $attribute]));
                return;
            }
        }
        
    }
}