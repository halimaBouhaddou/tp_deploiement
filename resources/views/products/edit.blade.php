<x-app-layout>
    <x-slot name="header">
        <h2>Éditer Produit</h2>
    </x-slot>

    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Éditer: {{ $product->name }}</h3>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="unit_price" class="form-label">Prix Unitaire</label>
                    <input type="number" id="unit_price" name="unit_price" class="form-control" step="0.01" min="0" value="{{ old('unit_price', $product->unit_price) }}" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
