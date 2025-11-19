<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public $token = null;
    public $hasToken = false;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->hasToken = Auth::user()->api_token !== null;
    }

    /**
     * Generate a new API token.
     */
    public function generateToken(): void
    {
        $this->token = Auth::user()->generateApiToken();
        $this->hasToken = true;
    }

    /**
     * Revoke the API token.
     */
    public function revokeToken(): void
    {
        Auth::user()->revokeApiToken();
        $this->token = null;
        $this->hasToken = false;
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('API Token') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Generate an API token to authenticate with the MCP server.') }}
        </p>
    </header>

    <div class="mt-6 space-y-6">
        @if($token)
            <div x-data="{ 
                token: {{ json_encode($token) }},
                copied: false,
                async copyToken() {
                    try {
                        await navigator.clipboard.writeText(this.token);
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2000);
                    } catch (err) {
                        // Fallback for older browsers
                        const input = document.createElement('input');
                        input.value = this.token;
                        input.style.position = 'fixed';
                        input.style.opacity = '0';
                        document.body.appendChild(input);
                        input.select();
                        try {
                            document.execCommand('copy');
                            this.copied = true;
                            setTimeout(() => { this.copied = false; }, 2000);
                        } catch (e) {
                            alert('Failed to copy. Please select and copy manually.');
                        }
                        document.body.removeChild(input);
                    }
                }
            }">
                <x-input-label for="token" :value="__('Your API Token')" />
                <div class="mt-2 flex items-start gap-2">
                    <div class="flex-1">
                        <div class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2.5">
                            <code class="text-sm font-mono text-gray-900 break-all select-all">{{ $token }}</code>
                        </div>
                    </div>
                    <button 
                        type="button"
                        x-on:click="copyToken()"
                        :class="copied ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                        class="w-[90px] py-2.5 hover:bg-gray-200 rounded-lg text-sm font-medium transition-colors flex items-center justify-center"
                    >
                        <span x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                    </button>
                </div>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Copy this token now. You won\'t be able to see it again after leaving this page.') }}
                </p>
            </div>
        @endif

        @if($hasToken && !$token)
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-sm text-gray-600">
                    {{ __('You have an active API token. Generating a new token will revoke the existing one.') }}
                </p>
            </div>
        @endif

        <div class="flex items-center gap-4">
            @if(!$hasToken || $token)
                <x-primary-button wire:click="generateToken">
                    {{ $hasToken ? __('Generate New Token') : __('Generate Token') }}
                </x-primary-button>
            @endif

            @if($hasToken && !$token)
                <x-danger-button wire:click="revokeToken" wire:confirm="Are you sure you want to revoke your API token? This will disable access to the MCP server.">
                    {{ __('Revoke Token') }}
                </x-danger-button>
            @endif
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
            <h3 class="text-sm font-medium text-gray-900 mb-2">{{ __('Usage Instructions') }}</h3>
            <div class="space-y-1.5 text-sm text-gray-600">
                <p>• Copy your API token and include it in the <code class="bg-white px-1.5 py-0.5 rounded text-xs font-mono">Authorization</code> header as <code class="bg-white px-1.5 py-0.5 rounded text-xs font-mono">Bearer YOUR_TOKEN</code></p>
                <p>• MCP endpoint: <code class="bg-white px-1.5 py-0.5 rounded text-xs font-mono">{{ url('/mcp/tasks') }}</code></p>
            </div>
        </div>
    </div>
</section>

