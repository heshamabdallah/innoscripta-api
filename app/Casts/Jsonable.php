<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Arr;

class Jsonable implements CastsAttributes
{
    /**
     * Save only JSON keys, the keys should be seperated by `&`.
     *
     * @var array
     */
    protected $keys;

    /**
     * Create a new cast class instance.
     *
     * @param  string|null  $keys
     * @return void
     */
    public function __construct(?string $keys = null)
    {
        $this->keys = $keys ? explode('&', $keys) : [];
    }

    /**
     * Cast the given value.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string $key
     * @param  mixed $value
     * @param  array $attributes
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_array($value)) {
            return $value;
        }

        return json_decode($value, true) ?? $value;
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string $key
     * @param  mixed $value
     * @param  array $attributes
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes)
    {
        if (is_array($value)) {
            if ($this->keys) {
                $value = Arr::isAssoc($value)
                    ? collect($value)->only($this->keys)
                    : collect($value)->map(
                        fn($value) => Arr::isAssoc($value)
                            ? collect($value)->only($this->keys)
                            : $value
                    )->toArray();
            }

            return json_encode($value);
        }

        return $value;
    }
}
