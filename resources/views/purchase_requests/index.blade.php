<h2>Liste des Purchase Requests</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<a href="{{ route('purchase-requests.create') }}">Créer une nouvelle demande</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    @foreach($purchaseRequests as $pr)
    <tr>
        <td>{{ $pr->id }}</td>
        <td>{{ $pr->product->name ?? '—' }}</td>
        <td>{{ $pr->quantity }}</td>
        <td>{{ $pr->status }}</td>
        <td>
            @if($pr->status === 'draft')
                <form method="POST" action="{{ route('purchase-requests.submit', $pr->id) }}">
                    @csrf
                    <button type="submit">Submit</button>
                </form>
            @elseif($pr->status === 'submitted')
                <form method="POST" action="{{ route('purchase-requests.validate', $pr->id) }}">
                    @csrf
                    <button type="submit">Validate</button>
                </form>
            @else
                —
            @endif
        </td>
    </tr>
    @endforeach
</table>
