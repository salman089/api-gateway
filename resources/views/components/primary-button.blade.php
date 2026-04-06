<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center bg-gray-900 text-white font-semibold py-2.5 px-6 rounded-xl hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors duration-200 shadow-sm']) }}>
    {{ $slot }}
</button>
