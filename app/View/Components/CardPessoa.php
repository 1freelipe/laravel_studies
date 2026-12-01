<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardPessoa extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public string $person, public array $languages)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-pessoa');
    }

    public function shouldRender(): bool {
        // Only render the component if the person has at least one language
        return count($this->languages) > 1;
    }

    public function colorName(): bool {
        // Only color the naem if the person is Felipe
        return $this->person === 'Felipe';
    }
}
