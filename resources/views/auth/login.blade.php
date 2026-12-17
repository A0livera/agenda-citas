<x-layout titulo="Iniciar sesión">
    <div class="mx-auto max-w-sm">
        <h1 class="text-3xl font-bold">Iniciar sesión</h1>
        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf
            <x-campo nombre="email" etiqueta="Correo electrónico" tipo="email" autocomplete="username" />
            <x-campo nombre="password" etiqueta="Contraseña" tipo="password" autocomplete="current-password" />
            <button class="boton w-full">Entrar</button>
        </form>
    </div>
</x-layout>
