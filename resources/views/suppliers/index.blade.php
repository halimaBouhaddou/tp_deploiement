<x-app-layout>
    <x-slot name="header">
        <h2>Fournisseurs</h2>
    </x-slot>

    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('suppliers.create') }}" class="btn btn-success">
                <i class="fas fa-plus mr-2"></i> Nouveau Fournisseur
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
            <h3 class="card-title">Liste des Fournisseurs</h3>
        </div>
        <div class="card-body">
            @forelse ($suppliers as $supplier)
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th style="width: 200px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-primary">{{ $supplier->id }}</span></td>
                            <td><strong>{{ $supplier->name }}</strong></td>
                            <td><a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a></td>
                            <td>{{ $supplier->phone ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-info" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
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
                    Aucun fournisseur trouvé. <a href="{{ route('suppliers.create') }}" class="alert-link">Créer un nouveau fournisseur</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
