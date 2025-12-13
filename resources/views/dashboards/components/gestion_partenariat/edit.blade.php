<h2 class="text-lg font-bold mb-4">Modifier Partenariat</h2>

<form action="{{ route('dashboard.partenariat.update', $partenariat) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Nom</label>
        <input type="text" name="nom" value="{{ $partenariat->nom }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="border p-2 w-full">{{ $partenariat->description }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>
