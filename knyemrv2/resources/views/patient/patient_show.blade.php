    <style>

        .modal-body {
            background-color: #f8f9fa; /* Set your preferred background color */
        }

        #patients_list.table-hover {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        #patients_list.table-hover th,
        #patients_list.table-hover td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        #patients_list.table-hover th {
            background-color: #6e8195;
            color: #fff;
        }

        #patients_list.table-hover td {
            background-color: #fbfbff;
            color: #000;
        }

        #created_at_section {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
        }
        #created_at_section p {
            margin: 0;
            font-weight: bold;
        }
        #replace-created-at {
            color: #35495e;
        }

    </style>
    
    <table id="patients_list" class="table table-hover">
        <tbody>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Prénom</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-a'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Nom</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-b'></p></td>
                </tr>
                
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Sexe</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-c'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Numéro Dossier</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-j'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Numéro</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-d'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Moyen De Paiement</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-e'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Email</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-f'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Addresse</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-g'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Nom (Urgence)</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-h'></p></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Numéro (Urgence)</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='replace-i'></p></td>
                </tr>

        </tbody>
    </table>

    <div id="created_at_section">
        <p>Derniere visite: <span id="replacecreatedat"></span></p>
        <!-- Replace with actual created at timestamp -->
    </div>