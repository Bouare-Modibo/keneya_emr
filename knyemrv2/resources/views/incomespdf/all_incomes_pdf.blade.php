<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Revenus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .ticket-summary {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .ticket-summary h1 {
            text-align: center;
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        .details {
            font-size: 16px;
            color: #555;
        }

        .details div {
            margin-bottom: 10px;
        }

        .details strong {
            color: #333;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="ticket-summary">
        <h3 style="text-align:center;">Revenus Général</h3>
        <div class="details">  
            <div><strong>Nombre de Facture(s):</strong> {{ str_replace(',', ' ', number_format($billCount)) }}</div>         
            <div><strong>Du:</strong> {{ \Carbon\Carbon::parse($date1)->format('d/m/Y') }}</div>
            <div><strong>Au:</strong> {{ \Carbon\Carbon::parse($date2)->format('d/m/Y') }}</div>
            <div><strong>Montant(XOF) - Cash:</strong> {{ str_replace(',', ' ', number_format($totalPrice)) }} CFA</div>
            <div><strong>Montant(XOF) - Assurance:</strong>{{ str_replace(',', ' ', number_format($totalInsurance)) }} CFA</div>
            <div><strong>Montant(XOF) - Pharmacie:</strong> {{ str_replace(',', ' ', number_format($totalPrice)) }} CFA</div>
            <div><strong>Total(XOF):</strong>{{ str_replace(',', ' ', number_format($grandTotal)) }} CFA</div>
            <div><strong>Status:</strong>Payé</div>
        </div>
        <div class="footer">
            SmartCode Software - 74 26 45 15
        </div>
    </div>
</body>
</html>

