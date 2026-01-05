<x-app-layout>
    <x-slot name="header">
        <h2>Éditer Fournisseur</h2>
    </x-slot>

    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Éditer: {{ $supplier->name }}</h3>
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

            <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="phone" class="form-label">Téléphone</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="address" class="form-label">Adresse</label>
                    <textarea id="address" name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
