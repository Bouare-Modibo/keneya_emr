@extends('layouts.template')
@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-transparent">
            <h4 class="text-center mb-0">Ajouter un prix de service</h4>
        </div>

        <div class="card-body p-6">
            <form action="{{ route('add_aservice_price') }}" method="post">@csrf 

                <div class="form-group mb-3">
                    <label for="service_id"><h5>Service</h5></label>
                    <select name="service_id" class="form-control form-control-lg" required>
                        <option value="">-- Sélectionner un service --</option>
                        @foreach($ss as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->cat_name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="payment_type_id"><h5>Méthode de paiement</h5></label>
                    <select name="payment_type_id" class="form-control form-control-lg" required>
                        <option value="">-- Sélectionner une méthode --</option>
                        @foreach($pp as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="price"><h5>Prix (CFA)</h5></label>
                    <input type="number" name="price" class="form-control form-control-lg" min="0" step="any" required>
                </div>

                <div class="row justify-content-center">
                    <button id="add_new_service_btn" type="submit" class="btn btn-lg btn-primary">
                        Valider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
