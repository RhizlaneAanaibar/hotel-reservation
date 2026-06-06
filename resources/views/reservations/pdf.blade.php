<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket Réservation #{{ $reservation->id }}</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .details { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details td { padding: 10px; border: 1px solid #ddd; }
        .total { font-size: 18px; font-weight: bold; color: #b45309; text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Hôtel Book — Confirmation</h2>
        <p>Merci pour votre confiance ! Voici le récapitulatif de votre demande.</p>
    </div>

    <h3>Détails de la Réservation #{{ $reservation->id }}</h3>
    <table class="details">
        <tr>
            <td><strong>Statut :</strong></td>
            <td>En attente de paiement</td>
        </tr>
        <tr>
            <td><strong>Date de Début :</strong></td>
            <td>{{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Date de Fin :</strong></td>
            <td>{{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Nombre de personnes :</strong></td>
            <td>{{ $reservation->nombre_personnes }}</td>
        </tr>
    </table>

    <p class="total">Montant Total : {{ number_format($reservation->prix_total, 2) }} MAD</p>

</body>
</html>