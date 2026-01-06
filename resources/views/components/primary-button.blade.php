<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary to-secondary border border-accent rounded-md font-semibold text-xs text-text-dark uppercase tracking-widest hover:from-primary-dark hover:to-secondary-dark focus:from-primary-dark focus:to-secondary-dark active:from-accent active:to-accent focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 transition ease-in-out duration-150 shadow-md hover:shadow-lg']) }}>
    {{ $slot }}
</button>
