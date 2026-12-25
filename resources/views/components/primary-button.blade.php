<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#E30613] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#C10811] focus:bg-[#C10811] active:bg-[#A0060E] focus:outline-none focus:ring-2 focus:ring-[#E30613] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
