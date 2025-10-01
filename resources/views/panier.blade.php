<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Panier</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      border-radius: 1rem;
    }
    .table thead {
      background: linear-gradient(90deg, #4f8cff, #6edb8f);
      color: white;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .btn {
      border-radius: 0.5rem;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card shadow-lg border-0">
        <div class="card-body p-5">
          <!-- Titre -->
          <h2 class="mb-5 text-center fw-bold text-dark">
            <i class="bi bi-cart-check-fill text-success"></i> Mon Panier
          </h2>

          @if(empty($panier))
            <div class="alert alert-warning text-center p-4 rounded-3 shadow-sm">
              <i class="bi bi-bag-x-fill fs-3 d-block mb-2"></i>
              Votre panier est vide.
              <div class="mt-3">
                <a href="{{ route('travail') }}" class="btn btn-primary px-4">
                  <i class="bi bi-shop"></i> Voir les produits
                </a>
              </div>
            </div>
          @else
            <div class="table-responsive rounded-3 overflow-hidden">
              <table class="table align-middle text-center">
                <thead>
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
                      <td>
                        <img src="{{ asset('storage/' . ($item['image'] ?? 'default.jpg')) }}" class="rounded-3 border shadow-sm" style="width:70px; height:70px; object-fit:cover;">
                      </td>
                      <td class="fw-semibold">{{ $item['nom'] }}</td>
                      <td>
                        <form action="{{ route('panier.mettreAJour', $id) }}" method="POST" class="d-flex justify-content-center align-items-center gap-2">
                          @csrf
                          <input type="number" name="quantite" value="{{ $item['quantite'] }}" min="1" class="form-control form-control-sm text-center shadow-sm" style="width:65px;">
                          <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-arrow-repeat"></i>
                          </button>
                        </form>
                      </td>
                      <td class="text-primary fw-semibold">{{ number_format($item['prix'], 0, ',', ' ') }} FCFA</td>
                      <td class="fw-bold">{{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA</td>
                      <td>
                        <a href="{{ route('panier.supprimer', $id) }}" class="btn btn-sm btn-outline-danger">
                          <i class="bi bi-trash3-fill"></i>
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- Total & Actions -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
              <h4 class="mb-0">
                Total : <span class="text-success fw-bold">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
              </h4>
              <div class="d-flex gap-2">
                <a href="{{ route('panier.vider') }}" >
                  <div class= "btn btn-outline-danger"> Vider le panier</div>
                </a>
                <form action="{{ route('commande.valider') }}" method="POST" style="display:inline-block">
                  @csrf
                  <button type="submit" class="btn btn-success shadow-sm">
                    <i class="bi bi-bag-check-fill"></i> Passer la commande
                  </button>
                </form>
              </div>
            </div>
          @endif

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.botpress.cloud/webchat/v3.3/inject.js"></script>
<script src="https://files.bpcontent.cloud/2025/09/29/16/20250929164251-A2GCAHBL.js" defer></script>
    
</body>
</html>
