@extends('layouts.app')
@section('title','Paiement')

@push('styles')
<style>
.payment-page{background:linear-gradient(135deg,#0A0F1E,#16324F);min-height:100vh;padding:4rem 0}
.payment-card{background:#fff;border-radius:20px;overflow:hidden;border:1px solid #E2D9CC;box-shadow:0 8px 32px rgba(0,0,0,.12);max-width:600px;margin:0 auto}
.payment-header{background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E;padding:2rem;text-align:center;position:relative;overflow:hidden}
.payment-header::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(circle,rgba(255,255,255,.1) 0%,transparent 70%);animation:shine 3s ease-in-out infinite}
@keyframes shine{0%,100%{transform:translateX(-100%) rotate(45deg)}50%{transform:translateX(100%) rotate(45deg)}}
.payment-header h2{font-family:'Cormorant Garamond',serif;font-size:1.8rem;margin-bottom:.5rem}
.payment-header p{font-size:.9rem;opacity:.9}
.payment-body{padding:2.5rem}
.reservation-summary{background:#F9F5EE;border-radius:15px;padding:1.5rem;margin-bottom:2rem;border:1px solid #E2D9CC}
.summary-title{font-family:'Cormorant Garamond',serif;font-size:1.3rem;color:#1a1a2e;margin-bottom:1rem;display:flex;align-items:center;gap:10px}
.summary-title i{color:#C9A84C}
.summary-item{display:flex;justify-content:space-between;align-items:center;padding:.8rem 0;border-bottom:1px solid #E2D9CC}
.summary-item:last-child{border-bottom:none;font-weight:700;font-size:1.1rem;color:#C9A84C}
.payment-methods{margin-bottom:2rem}
.methods-title{font-family:'Cormorant Garamond',serif;font-size:1.3rem;color:#1a1a2e;margin-bottom:1.5rem;display:flex;align-items:center;gap:10px}
.methods-title i{color:#C9A84C}
.method-option{background:#F9F5EE;border:2px solid #E2D9CC;border-radius:12px;padding:1.2rem;margin-bottom:1rem;cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:15px}
.method-option:hover{border-color:#C9A84C;transform:translateY(-2px);box-shadow:0 4px 15px rgba(201,168,76,.2)}
.method-option.selected{border-color:#C9A84C;background:#FEFCF7}
.method-icon{width:50px;height:50px;background:linear-gradient(135deg,#C9A84C,#E8C97A);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#0A0F1E;font-size:1.2rem}
.method-info{flex:1}
.method-name{font-weight:600;color:#1a1a2e;margin-bottom:2px}
.method-desc{font-size:.85rem;color:#8492A6}
.method-radio{display:none}
.card-fields{display:grid;gap:1rem;background:#FEFCF7;border:1.5px solid rgba(201,168,76,.35);border-radius:14px;padding:1.2rem;margin:0 0 1.4rem}
.card-fields.hidden{display:none}
.card-fields-title{display:flex;align-items:center;gap:9px;font-weight:800;color:#1a1a2e;margin-bottom:.2rem}
.card-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.pay-field{display:flex;flex-direction:column;gap:6px}
.pay-field.full{grid-column:1/-1}
.pay-field label{font-size:.7rem;font-weight:800;color:#8492A6;text-transform:uppercase;letter-spacing:.6px}
.pay-field input{border:1.5px solid #E2D9CC;border-radius:10px;background:#fff;padding:11px 13px;font-family:'Outfit',sans-serif;font-size:.9rem;outline:none;transition:.2s}
.pay-field input:focus{border-color:#C9A84C;box-shadow:0 0 0 3px rgba(201,168,76,.12)}
.pay-error{color:#c0392b;font-size:.78rem;font-weight:700}
.card-note{font-size:.78rem;color:#8492A6;line-height:1.5;margin:0}
.pay-button{background:linear-gradient(135deg,#C9A84C,#E8C97A);color:#0A0F1E;border:none;border-radius:12px;padding:1.2rem;font-family:'Outfit',sans-serif;font-weight:700;font-size:1.1rem;width:100%;cursor:pointer;transition:all .3s;display:flex;align-items:center;justify-content:center;gap:10px;text-decoration:none;margin-top:1rem}
.pay-button:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(201,168,76,.4)}
.pay-button i{font-size:1.2rem}
.security-notice{background:#E8F5E8;border:1px solid #4CAF50;border-radius:10px;padding:1rem;margin-top:1.5rem;text-align:center}
.security-notice i{color:#4CAF50;margin-right:8px}
.security-notice p{margin:0;font-size:.85rem;color:#2E7D32}
@media(max-width:560px){.card-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')

<div class="payment-page">
  <div class="container">
    <div class="payment-card">

      {{-- HEADER --}}
      <div class="payment-header">
        <h2><i class="bi bi-credit-card me-2"></i>Paiement Sécurisé</h2>
        <p>Finalisez votre réservation en toute sécurité</p>
      </div>

      {{-- BODY --}}
      <div class="payment-body">

        {{-- RÉSUMÉ RÉSERVATION --}}
        <div class="reservation-summary">
          <h3 class="summary-title">
            <i class="bi bi-receipt"></i>
            Récapitulatif de votre réservation
          </h3>

          <div class="summary-item">
            <span><i class="bi bi-building me-2"></i>Hôtel</span>
            <strong>{{ $reservation->chambre->hotel->nom }}</strong>
          </div>

          <div class="summary-item">
            <span><i class="bi bi-door-open me-2"></i>Chambre</span>
            <strong>N° {{ $reservation->chambre->numero }}</strong>
          </div>

          <div class="summary-item">
            <span><i class="bi bi-calendar-event me-2"></i>Du {{ $reservation->date_debut->format('d/m/Y') }} au {{ $reservation->date_fin->format('d/m/Y') }}</span>
            <span>{{ $reservation->date_debut->diffInDays($reservation->date_fin) }} nuits</span>
          </div>

          <div class="summary-item">
            <span><i class="bi bi-cash me-2"></i>Total à payer</span>
            <span class="text-primary fw-bold fs-5">{{ number_format($reservation->prix_total, 2) }} MAD</span>
          </div>
        </div>

        {{-- MÉTHODES DE PAIEMENT --}}
        <div class="payment-methods">
          <h3 class="methods-title">
            <i class="bi bi-wallet2"></i>
            Choisissez votre méthode de paiement
          </h3>

          <form action="{{ route('paiements.store', $reservation->id) }}" method="POST" id="payment-form">
            @csrf

            {{-- CARTE BANCAIRE --}}
            <div class="method-option selected" data-method="carte">
              <input type="radio" name="methode" value="carte" class="method-radio" checked>
              <div class="method-icon">
                <i class="bi bi-credit-card"></i>
              </div>
              <div class="method-info">
                <div class="method-name">Carte bancaire</div>
                <div class="method-desc">Visa, MasterCard, Maestro</div>
              </div>
              <div class="selection-indicator">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <i class="bi bi-circle text-muted fs-5" style="display: none;"></i>
              </div>
            </div>

            {{-- ESPÈCES --}}
            <div class="method-option" data-method="especes">
              <input type="radio" name="methode" value="especes" class="method-radio">
              <div class="method-icon">
                <i class="bi bi-cash"></i>
              </div>
              <div class="method-info">
                <div class="method-name">Paiement en espèces</div>
                <div class="method-desc">À l'arrivée à l'hôtel</div>
              </div>
              <div class="selection-indicator">
                <i class="bi bi-check-circle-fill text-success fs-5" style="display: none;"></i>
                <i class="bi bi-circle text-muted fs-5"></i>
              </div>
            </div>

            {{-- VIREMENT --}}
            <div class="method-option" data-method="virement">
              <input type="radio" name="methode" value="virement" class="method-radio">
              <div class="method-icon">
                <i class="bi bi-bank"></i>
              </div>
              <div class="method-info">
                <div class="method-name">Virement bancaire</div>
                <div class="method-desc">Transfert direct</div>
              </div>
              <div class="selection-indicator">
                <i class="bi bi-check-circle-fill text-success fs-5" style="display: none;"></i>
                <i class="bi bi-circle text-muted fs-5"></i>
              </div>
            </div>

            <div class="card-fields" id="card-fields">
              <div>
                <div class="card-fields-title">
                  <i class="bi bi-credit-card-2-front"></i>
                  Informations de la carte
                </div>
                <p class="card-note">Simulation uniquement: ces donnees ne sont pas enregistrees.</p>
              </div>

              <div class="card-grid">
                <div class="pay-field full">
                  <label for="card_name">Nom sur la carte</label>
                  <input id="card_name" name="card_name" value="{{ old('card_name') }}" placeholder="Ex: Yassine El Amrani" autocomplete="cc-name">
                  @error('card_name') <span class="pay-error">{{ $message }}</span> @enderror
                </div>

                <div class="pay-field full">
                  <label for="card_number">Numero de carte</label>
                  <input id="card_number" name="card_number" value="{{ old('card_number') }}" placeholder="4242 4242 4242 4242" inputmode="numeric" autocomplete="cc-number" maxlength="23">
                  @error('card_number') <span class="pay-error">{{ $message }}</span> @enderror
                </div>

                <div class="pay-field">
                  <label for="card_expiry">Expiration</label>
                  <input id="card_expiry" name="card_expiry" value="{{ old('card_expiry') }}" placeholder="MM/YY" inputmode="numeric" autocomplete="cc-exp" maxlength="5">
                  @error('card_expiry') <span class="pay-error">{{ $message }}</span> @enderror
                </div>

                <div class="pay-field">
                  <label for="card_cvv">CVV</label>
                  <input id="card_cvv" name="card_cvv" value="{{ old('card_cvv') }}" placeholder="123" inputmode="numeric" autocomplete="cc-csc" maxlength="4">
                  @error('card_cvv') <span class="pay-error">{{ $message }}</span> @enderror
                </div>
              </div>
            </div>

            {{-- BOUTON PAIEMENT --}}
            <button type="submit" class="pay-button" id="pay-button">
              <i class="bi bi-shield-check"></i>
              Confirmer le paiement - {{ number_format($reservation->prix_total, 2) }} MAD
            </button>

          </form>
        </div>

        {{-- SÉCURITÉ --}}
        <div class="security-notice">
          <i class="bi bi-shield-lock"></i>
          <p><strong>Paiement 100% sécurisé</strong> - Vos données bancaires sont protégées par cryptage SSL</p>
        </div>

      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const methodOptions = document.querySelectorAll('.method-option');
    const radios = document.querySelectorAll('.method-radio');
    const cardFields = document.getElementById('card-fields');
    const cardInputs = cardFields ? cardFields.querySelectorAll('input') : [];

    function syncCardFields() {
        const selected = document.querySelector('input[name="methode"]:checked');
        const isCard = selected && selected.value === 'carte';

        if (cardFields) {
            cardFields.classList.toggle('hidden', !isCard);
        }

        cardInputs.forEach(input => {
            input.required = isCard;
            input.disabled = !isCard;
        });
    }

    // Initialize default selection on page load
    function initializeSelection() {
        methodOptions.forEach(option => {
            const method = option.dataset.method;
            const radio = option.querySelector(`input[value="${method}"]`);
            const indicator = option.querySelector('.selection-indicator');
            const checkIcon = indicator ? indicator.querySelector('.bi-check-circle-fill') : null;
            const circleIcon = indicator ? indicator.querySelector('.bi-circle') : null;

            if (radio && radio.checked) {
                option.classList.add('selected');
                if (checkIcon) checkIcon.style.display = 'inline-block';
                if (circleIcon) circleIcon.style.display = 'none';
            } else {
                option.classList.remove('selected');
                if (checkIcon) checkIcon.style.display = 'none';
                if (circleIcon) circleIcon.style.display = 'inline-block';
            }
        });
        syncCardFields();
    }

    // Initialize on page load
    initializeSelection();

    methodOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            methodOptions.forEach(opt => {
                opt.classList.remove('selected');
                const indicator = opt.querySelector('.selection-indicator');
                const checkIcon = indicator ? indicator.querySelector('.bi-check-circle-fill') : null;
                const circleIcon = indicator ? indicator.querySelector('.bi-circle') : null;
                if (checkIcon) checkIcon.style.display = 'none';
                if (circleIcon) circleIcon.style.display = 'inline-block';
            });

            // Add selected class to clicked option
            this.classList.add('selected');
            const indicator = this.querySelector('.selection-indicator');
            const checkIcon = indicator ? indicator.querySelector('.bi-check-circle-fill') : null;
            const circleIcon = indicator ? indicator.querySelector('.bi-circle') : null;
            if (checkIcon) checkIcon.style.display = 'inline-block';
            if (circleIcon) circleIcon.style.display = 'none';

            // Check the corresponding radio button
            const method = this.dataset.method;
            const radio = document.querySelector(`input[name="methode"][value="${method}"]`);
            if (radio) radio.checked = true;
            syncCardFields();
        });
    });

    const cardNumber = document.getElementById('card_number');
    const cardExpiry = document.getElementById('card_expiry');
    const cardCvv = document.getElementById('card_cvv');

    if (cardNumber) {
        cardNumber.addEventListener('input', function() {
            const digits = this.value.replace(/\D/g, '').slice(0, 19);
            this.value = digits.replace(/(.{4})/g, '$1 ').trim();
        });
    }

    if (cardExpiry) {
        cardExpiry.addEventListener('input', function() {
            const digits = this.value.replace(/\D/g, '').slice(0, 4);
            this.value = digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
        });
    }

    if (cardCvv) {
        cardCvv.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 4);
        });
    }

    // Form submission with loading state
    const form = document.getElementById('payment-form');
    const payButton = document.getElementById('pay-button');

    form.addEventListener('submit', function(e) {
        payButton.innerHTML = '<i class="bi bi-hourglass-split"></i> Traitement en cours...';
        payButton.disabled = true;
        payButton.style.pointerEvents = 'none';
    });
});
</script>
@endpush

@endsection
