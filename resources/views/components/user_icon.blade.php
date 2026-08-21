<div class="shrink-0 flex items-center">
    <a href="{{ route('dashboard') }}">
        <img
            src="{{ auth()->user()->profile_img }}"
            alt="Profile Photo"
            class="block h-9 w-9 rounded-full object-cover">
    </a>
</div>