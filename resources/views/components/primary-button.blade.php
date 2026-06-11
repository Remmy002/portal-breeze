<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center w-full px-4 py-3
        bg-brand border border-transparent rounded-lg
        font-semibold text-sm text-white tracking-wide
        shadow-md shadow-brand/30
        hover:bg-brand-dark hover:shadow-lg hover:shadow-brand/40
        focus:outline-none focus:ring-2 focus:ring-brand-accent focus:ring-offset-2
        active:scale-[0.98]
        transition-all ease-in-out duration-150',
]) }}>
    {{ $slot }}
</button>