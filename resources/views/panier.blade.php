@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">🛒 Mon Panier</h2>

    {{-- Messages de succès --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(empty($panier))
        <div class="alert alert-warning text-center">Votre panier est vide.</div>
    @else
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($panier as $id => $item)
                    @php $total += $item['prix'] * $item['quantite']; @endphp
                    <tr>
                        {{-- Image par défaut si $item['image'] n'existe pas --}}
                        <td>
                            <img src="{{ asset('images/' . ($item['image'] ?? 'default.jpg')) }}" 
                                 width="60" class="rounded">
                        </td>
                        <td>{{ $item['nom'] }}</td>
                        <td>
                            <form action="{{ route('panier.mettreAJour', $id) }}" method="POST" class="d-flex justify-content-center">
                                @csrf
                                <input type="number" name="quantite" value="{{ $item['quantite'] }}" min="1" class="form-control w-25 me-2 text-center">
                                <button type="submit" class="btn btn-sm btn-primary">✔</button>
                            </form>
                        </td>
                        <td>{{ number_format($item['prix'], 0, ',', ' ') }} FCFA</td>
                        <td>{{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA</td>
                        <td>
                            <a href="{{ route('panier.supprimer', $id) }}" class="btn btn-danger btn-sm">🗑 Supprimer</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <h4>Total : <span class="text-success">{{ number_format($total, 0, ',', ' ') }} FCFA</span></h4>
            <div>
                <a href="{{ route('panier.vider') }}" class="btn btn-warning">🗑 Vider le panier</a>
                <a href="#" class="btn btn-success">✅ Passer la commande</a>
            </div>
        </div>
    @endif
</div>
@endsection
