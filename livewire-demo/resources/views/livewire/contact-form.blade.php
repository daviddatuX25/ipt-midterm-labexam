<div>
    @if (session()->has('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form wire:submit.prevent="submit">
        <div>
            <label>Name</label><br>
            <input type="text" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>
        <br>
        <div>
            <label>Message</label><br>
            <textarea wire:model="message"></textarea>
            @error('message') <span>{{ $message }}</span> @enderror
        </div>
        <br>
        <p>Characters typed: {{ $this->messageLength }}</p>
        <br>
        <button type="submit">Send Message</button>
    </form>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('messageSent', () => {
                alert('Message was sent!');
            });
        });
    </script>
</div>
