<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .prescription {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .patient-info {
            margin-bottom: 20px;
        }

        .medications {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .medications th, .medications td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .footer {
            text-align: left;
        }

        .footer2 {
            text-align: center;
            font-size:10px;
        }

    </style>
    <title>Ordonnace</title>
</head>
<body>
    <div class="prescription">
        <div class="header">
            <h2>Prescription Médicale</h2>
        </div>

        <div class="patient-info">
            <p><strong>Patient: </strong> {{ $patient->fname }} {{ $patient->lname }}</p>
            <p><strong>Age: </strong> {{ $patient->age }}</p>
            <p><strong>Date: </strong> {{ $currentDate }}</p>
        </div>

        ------------------------------------------------------------------------

        <p>{{ $pres->content }}</p>

        ------------------------------------------------------------------------
        <br>
        <div class="footer">
            <p>Signature du médecin: _______________</p>
        </div>

        <div class="footer2">
            <p>Développé par SmartCode Software</p>
            <p>+22374264515</p>
        </div>
    </div>
</body>
</html>