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

    <section class="section_section">
			<header>
				<div class="grid-container">
					<div class="leftone" id="pn"></div>
					<div></div>
          <div></div>
				</div>
			</header>
          <table class="med_tablee">
            <tr>
              <th class="med_th_td med_th" rowspan="8" width="70px"><p id="ctndate"> </p></th>
            </tr>
            <tr>
              <td class="med_th_td" width="80px"><b>Motif de Consultation</b></td>
              <td class="med_th_td" width="100px">
                <p id="ctnsymstom">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Hypothèse Diagnostic</b></td>
              <td class="med_th_td" width="100px">
                <p id="hypodiag">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Examen Complémentaire</b></td>
              <td class="med_th_td" width="100px">
                <p id="examcomp">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Diagnostic Retenu</b></td>
              <td class="med_th_td" width="100px">
                <p id="diagret">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Plans de traitement</b></td>
              <td class="med_th_td" width="100px">
                <p id="ctnplans">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Questions directe</b></td>
              <td class="med_th_td" width="100px">
                <p id="ctnquestion">...</p>
              </td>
            </tr>

            <tr>
              <td class="med_th_td" width="80px"><b>Suivi</b></td>
              <td class="med_th_td" width="100px">
                <p id="suivi">...</p>
              </td>
            </tr>

          </table>

	</section>


  <script>

        $(document).on('click', '#viewcdButton', function(e) {
            e.preventDefault();
            let r_id = $(this).data('rid');
            let pname = $(this).data('pname');
            document.getElementById('pn').innerText = pname;
            console.log("<><><><><> record id <><><><><>" + r_id);

                    $.ajax({
                        url: '{{ route('get_cd') }}',
                        method: 'get',
                        data: {
                            id: r_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            
                            document.getElementById('ctnplans').innerText = response.treatment_plans;
                            document.getElementById('ctnsymstom').innerText = response.sysmptoms;
                            document.getElementById('ctnquestion').innerText = response.direct_question;

                            document.getElementById('hypodiag').innerText = response.hypothese_diagnostic;
                            document.getElementById('diagret').innerText = response.diagnostic_retenu;
                            document.getElementById('suivi').innerText = response.suivi;
                            document.getElementById('examcomp').innerText = response.clinic_exams;
                            document.getElementById('ctnplans').innerText = response.treatment_plans;

                            
                            var createdAt = response.created_at;

                            // Create a new Date object with the createdAt value
                            var date = new Date(createdAt);

                            // Format the date using the desired options
                            var formattedDate = date.toLocaleDateString('fr-FR', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                            });
                            document.getElementById('ctndate').innerText = formattedDate;

                        }
                    });
        })

  </script>
