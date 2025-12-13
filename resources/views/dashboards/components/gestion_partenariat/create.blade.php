<h2 class="text-lg font-bold mb-4">Créer un Partenariat</h2>

<form action="{{ route('gestion-partenariat.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Nom</label>
        <input type="text" name="nom" class="w-full border px-2 py-1" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border px-2 py-1"></textarea>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Créer</button>
</form>
