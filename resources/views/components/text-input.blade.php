@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'block w-full rounded-lg border-gray-300 shadow-sm
        focus:border-brand focus:ring-brand
        transition duration-150 ease-in-out
        py-2.5 px-3.5 text-sm'
]) }}>