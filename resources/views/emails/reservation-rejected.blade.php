<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation refusée</title>
</head>
<body style="margin:0; padding:0; background:#f5f1ea; font-family:Arial, sans-serif; color:#2d2019;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; padding:32px; border-radius:16px;">
        <h2 style="margin:0 0 16px; color:#2d2019;">Réservation refusée</h2>

        <p style="font-size:16px; line-height:1.7; margin:0 0 16px;">
            Bonjour {{ $reservation->name }},
        </p>

        <p style="font-size:16px; line-height:1.7; margin:0 0 16px;">
            Nous sommes désolés de vous informer que votre demande de réservation a été refusée pour le moment.
            Merci de nous contacter pour discuter d’un autre créneau ou d’une autre option.
        </p>

        <div style="background:#f7f3ee; padding:18px; border-radius:12px; margin:20px 0;">
            <p style="margin:0 0 8px;"><strong>Service :</strong> {{ $reservation->service?->name ?? 'Service non défini' }}</p>
            <p style="margin:0 0 8px;"><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->date)->translatedFormat('d/m/Y') }}</p>
            <p style="margin:0;"><strong>Heure :</strong> {{ $reservation->time }}</p>
        </div>

        <p style="font-size:16px; line-height:1.7; margin:0;">
            Nous restons à votre disposition pour trouver une solution adaptée à votre besoin.
        </p>
    </div>
</body>
</html>
