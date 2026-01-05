<h2>Create Purchase Request</h2>

<form action="{{ route('purchase-requests.store') }}" method="POST">
    @csrf

    <label>Produit:</label>
    <select name="product_id" required>
        @foreach($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
        @endforeach
    </select>

    <label>Quantité:</label>
    <input type="number" name="quantity" min="1" required>

    <button type="submit">Créer</button>
</form>
