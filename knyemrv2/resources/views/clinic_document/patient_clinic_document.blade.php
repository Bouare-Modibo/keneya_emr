@extends('layouts.folder_itself')
@section('content')

  <style>
			.gencol2 {
				-webkit-box-flex: 0;
				-ms-flex: 0 0 50%;
				flex: 3 0 48%;
				max-width: 30%;
				margin-left: 3%;
				position: relative;
				width: 100%;
				margin-bottom: 5%;
			}

			#ov_col {
				/* border-radius: 10px; */
				border-radius: 0.75rem; 

				/* border: 14px solid #757517; */
				text-align: center;
				background-image: linear-gradient(
						to right top,
						rgb(226, 226, 226),
						rgb(230, 230, 230),
						rgb(236, 236, 236)
					) !important;
					
			}

			#spacee {
				margin-top: 40px;
				margin-bottom: 30px;
			}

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

            <div class="row">
                    <div class="gencol2" id='ov_col'>
                        <h4 style="text-align: center; margin-top: 20px;">Information Personnelle</h4>
                        <div class="van_content">
                            <div id="spacee">
                                <h4>Nom: <span style="font-weight: 300">{{$patient->fname}} {{$patient->lname}}</span></h4>
                                <h4>No Patient:<span style="font-weight: 300"> </h4>
                                <h4>Moyen De paiement: <span style="font-weight: 300"></span></h4>
                                <h4>Téléphone: <span style="font-weight: 300"></span></h4>
                                <h4>Gender: <span style="font-weight: 300"></span></h4>
                                <h4>Addresse: <span style="font-weight: 300"></span></h4>
                            </div>
                        </div>
                    </div>

                    <div class="gencol2" id='ov_col'>
                        <h4 style="text-align: center;margin-top: 20px;">Signes Vitaux</h4>
                        <div class="">
                            <div>
                                <div id="spacee">
                                    <h4>Pouls: <span style="font-weight: 300"></span></h4>
                                    <h4>Fréquence Respiratoire: <span style="font-weight: 300"> </span></h4>
                                    <h4>Température: <span style="font-weight: 300"></span></h4>
                                    <h4>Tension artérielle: <span style="font-weight: 300"></span></h4>
                                    <h4> Saturation en oxygène: <span style="font-weight: 300"></span></h4>
                                    <h4> Note: <span style="font-weight: 300"></span></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="gencol2"  id='ov_col'>
                        <h4 style="text-align: center; margin-top: 20px;">Signes Vitaux</h4>
                        <div class="">
                            <div>
                                <div id="spacee">
                                </div>
                            </div>
                        </div>
                    </div>
            </div>


            <div class="van_center">     
                <h1 class="mr-2">Documentation Cliniques</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                  <div class="card mb-4">
                          <div class="card-header bg-transparent">
                              <div class="row" style="align-items: center;">
                                  <div class="col-md-6">

                                  </div>
                                  <div class="text-right col-md-6">
                                          <!-- <button type="button"  class="btn btn-danger" 
                                              data-toggle="modal"
                                              data-pid="{{$patient_id}}" 
                                              id=""
                                              data-target="#" >
                                                  Imprimer
                                          </button> -->
                                  </div>
                              </div>
                          </div>

                          <div class="card-body p-6">            
                              <section class="section_section">
                                  <header>
                                      <div class="grid-container">
                                          <div class="leftone" id="pn">Patient: {{$patient->fname}} {{$patient->lname}}</div>
                                          <div>No: {{$patient->patient_no}}</div>
                                          <div></div>
                                      </div>
                                  </header>
                                  @foreach ($clinicDocuments as $date => $documents)
                                      <table class="med_tablee">
                                          <tr>
                                              <th class="med_th_td med_th" rowspan="8" width="70px"><p id="ctndate">{{ $date }}</p></th>
                                          </tr>
                                          @foreach ($documents as $document)
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Motif de Consultation</b></td>
                                                  <td class="med_th_td" width="100px"><p id="ctnsymstom">{{ $document->sysmptoms }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Hypothèse Diagnostic</b></td>
                                                  <td class="med_th_td" width="100px"><p id="hypodiag">{{ $document->clinic_exams }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Examen Complémentaire</b></td>
                                                  <td class="med_th_td" width="100px"><p id="examcomp">{{ $document->treatment_plans }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Diagnostic Retenu</b></td>
                                                  <td class="med_th_td" width="100px"><p id="diagret">{{ $document->direct_question }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Plans de traitement</b></td>
                                                  <td class="med_th_td" width="100px"><p id="ctnplans">{{ $document->treatment_plans }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Questions directe</b></td>
                                                  <td class="med_th_td" width="100px"><p id="ctnquestion">{{ $document->direct_question }}</p></td>
                                              </tr>
                                              <tr>
                                                  <td class="med_th_td" width="80px"><b>Suivi</b></td>
                                                  <td class="med_th_td" width="100px"><p id="suivi">{{ $document->direct_question }}</p></td>
                                              </tr>
                                          @endforeach
                                      </table>
                                      <br>
                                  @endforeach
                              </section>                            
                          </div>
                  </div>
            </div>
    

@endsection
