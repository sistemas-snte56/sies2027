<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="h-11 px-4 rounded-lg bg-naranja-500 hover:bg-naranja-600 text-white font-semibold cursor-pointer transition">
            Cerrar sesión
        </button>
    </form>
</div>