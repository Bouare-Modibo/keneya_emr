<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
          .content{
              white-space: normal !important;
          }

          .leftone{
              text-align: left!important;
          }

          .section_section {
              border: 1px solid #ccc;
              padding: 10px;
              margin-bottom: 20px;
          }


          .med_tablee {
              border-collapse: collapse;
              width: 100%;
              font-size: 15px;
          }

          .med_th_td {
              border: 1px solid #ccc;
              padding: 3px;
              text-align: left;
          }

          .med_th {
              background-color: #f2f2f2;
          }

          .grid-container {
              display: grid;
              align-content: space-evenly;
              grid-template-columns: auto auto auto;
              gap: 10px;
              background-color: #FFF;
          }

          .grid-container > div {
              background-color: rgba(255, 255, 255, 0.8);
              text-align: center;
              padding: 20px 1px;
              font-size: 25px;
          }

          .grid-containertwo {
              display: grid;
              align-content: space-evenly;
              grid-template-columns: auto auto auto;

              background-color: #FFF;
          }

          .grid-containertwo > div {
              background-color: rgba(255, 255, 255, 0.8);
              text-align: left;
              padding: 1px 0;
          }

          .overflow-wrap-hack{
              max-width:1px;
          }
          
  </style>
</head>
<body>
    <h1 style="text-align:center;">Keneya EMR</h1>
    <section class="section_section">
        <header>
            <div class="grid-container">
                <div class="leftone" id="pn">Patient: {{ $patient->fname }} {{ $patient->lname }}, No: {{ $patient->patient_no }}</div>
                <div></div>
            </div>
        </header>
        <table class="med_tablee">
            <tr>
                <th class="med_th_td med_th" rowspan="8" width="70px">
                    <p id="ctndate">{{ $cd->created_at->format('d-m-Y') }}</p>
                </th>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Motif de Consultation</b></td>
                <td class="med_th_td" width="100px">
                    <p id="ctnsymstom">{{ $cd->sysmptoms }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Hypothèse Diagnostic</b></td>
                <td class="med_th_td" width="100px">
                    <p id="hypodiag">{{ $cd->clinic_exams }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Examen Complémentaire</b></td>
                <td class="med_th_td" width="100px">
                    <p id="examcomp">{{ $cd->treatment_plans }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Diagnostic Retenu</b></td>
                <td class="med_th_td" width="100px">
                    <p id="diagret">{{ $cd->direct_question }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Plans de traitement</b></td>
                <td class="med_th_td" width="100px">
                    <p id="ctnplans">{{ $cd->treatment_plans }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Questions directe</b></td>
                <td class="med_th_td" width="100px">
                    <p id="ctnquestion">{{ $cd->direct_question }}</p>
                </td>
            </tr>
            <tr>
                <td class="med_th_td" width="80px"><b>Suivi</b></td>
                <td class="med_th_td" width="100px">
                    <p id="suivi">{{ $cd->suivi ?? '' }}</p>
                </td>
            </tr>
        </table>
    </section>
</body>
</html>
