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
            text-align: center;
        }
    </style>
    <title>Medical Prescription</title>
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

        <table class="medications">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Commande</th>
                    <th>Quantité</th>
                    <th>Dosage</th>
                    <th>Prescrit par</th>
                </tr>
            </thead>
            <tbody>
                @foreach($drugs as $key => $d)
                    <tr>
                        <td>{{ ($key + 1) }}</td>
                        <td>{{ $d->drug_name }}</td>
                        <td>{{ $d->drug_quantity }}</td>
                        <td>{{ $d->dosage }}</td>
                        <td>{{ $d->doc_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Signature du médecin: _______________________</p>
        </div>
    </div>
</body>
</html>