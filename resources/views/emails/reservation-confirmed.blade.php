<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation confirmée</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f7f3ee; padding: 30px; color: #44403c;">

    <div style="max-width: 560px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

        <h1 style="color: #57534e; text-align: center;">
            AMARA Wellness Spa
        </h1>

        <hr style="border: 0; border-top: 1px solid #e7e5e4;">

        <h2>Réservation confirmée</h2>

        <p>Bonjour {{ $reservation->name }},</p>

        <p>
            Votre réservation pour
            <strong>{{ $reservation->service?->name ?? 'notre service' }}</strong>
            a bien été validée.
        </p>

        <p>
            <strong>Date :</strong>
            {{ \Illuminate\Support\Facades\Date::parse($reservation->date)->translatedFormat('d F Y') }}
        </p>

        <p>
            <strong>Heure :</strong>
            {{ \Illuminate\Support\Facades\Date::parse($reservation->time)->format('H:i') }}
        </p>

        <p><strong>Salle :</strong> {{ $reservation->room ?: 'Salle de soins Amara' }}</p>

        <p>
            Nous vous attendons avec plaisir pour votre moment de bien-être.
        </p>

        <p>Merci de votre confiance,</p>

        <p><strong>Amara Wellness Spa</strong></p>

    </div>

</body>
</html>
