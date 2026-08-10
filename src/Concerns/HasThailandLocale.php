<?php

namespace Baleethai\ThailandPlugin\Concerns;

use Closure;

trait HasThailandLocale
{
    protected string|Closure|null $locale = null;

    public function locale(string|Closure|null $locale): static
    {
        $this->locale = $locale;

        return $this;
    }

    protected function getLocaleColumn(): string
    {
        $locale = $this->evaluate($this->locale) ?? config('thailand-plugin.locale', 'th');

        return "name_{$locale}";
    }
}
