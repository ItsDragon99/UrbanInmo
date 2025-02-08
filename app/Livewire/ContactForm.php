<?php

namespace App\Livewire;

use App\Models\RealEstate;
use App\Validation\MessageRules;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ContactForm extends Component
{
    public RealEstate $realEstate;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    public bool $sent = false;

    public function mount(): void
    {
        if ($user = auth()->user()) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = (string) $user->phone;
        }
    }

    protected function rules(): array
    {
        return MessageRules::rules();
    }

    public function submit(): void
    {
        $data = $this->validate();

        $key = 'contact:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('message', 'Enviaste demasiados mensajes. Intenta de nuevo en un minuto.');

            return;
        }
        RateLimiter::hit($key);

        $this->realEstate->user->messages()->create([...$data, 'real_estate_id' => $this->realEstate->id]);

        $this->reset('message');
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
