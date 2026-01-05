<x-app-layout>
    <x-slot name="header">
        <h2>Produits</h2>
    </x-slot>

    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Nouveau Produit
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header border-0">
            <h3 class="card-title">Liste des Produits</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            @forelse ($products as $product)
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nom</th>
                            <th>Prix Unitaire</th>
                            <th style="width: 200px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-primary">{{ $product->id }}</span></td>
                            <td>{{ $product->name }}</td>
                            <td><span class="badge bg-success">{{ number_format($product->unit_price, 2, ',', ' ') }} €</span></td>
                            <td>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-info" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @empty
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    Aucun produit trouvé. <a href="{{ route('products.create') }}" class="alert-link">Créer un nouveau produit</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
