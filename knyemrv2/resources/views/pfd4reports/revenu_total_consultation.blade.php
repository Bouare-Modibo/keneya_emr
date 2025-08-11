<!DOCTYPE html>
<html>
<head>
        <style>
            #customers {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            #customers td, #customers th {
                border: 1px solid #ddd;
                padding: 8px;
            }

            #customers tr:nth-child(even){background-color: #f2f2f2;}

            #customers tr:hover {background-color: #ddd;}

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #04AA6D;
                color: white;
            }

            li {
                display: block;
            }

            
            .container {
                display: flex;
                align-items: center;
                height: 100vh;
            }

            .centered-content {
                text-align: center;
            }

            /* .logo {
                margin-right: 10px; 
            } */

            #summaryTable {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 50%;
                margin-top: 20px;
                float: left;
            }

            #summaryTable th, #summaryTable td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: center;
            }

            #summaryTable th {
                background-color: #04AA6D;
                color: white;
            }

        </style>
        <title>Rapport</title>
</head>
<body>

    <div class="container">
        <div class="centered-content">
            <h1>Revenu total pour consultation</h1>
            <h4>Du date1 au  date2</h4>
        </div>
    </div>
    <table id="customers" >
        <thead>
            <tr>
                <th>Nombre de Facture(s)</th>
                <th>Montant(XOF) - Liquide</th>
                <th>Montant(XOF) - Assurance</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            
                <tr>
                    <td>{{ $bill->car_no }}</td>
                    <td>{{ $bill->centre_name }}</td>
                    <td>{{ $bill->created_at }}</td>
                    <td>{{ $bill->tarif }}</td>
                </tr>
           
        </tbody>
    </table>
    <br>

    <h4 style="text-align:right;margin-top:100px"><a href="">Signature</a></h4>
</body>
</html>
