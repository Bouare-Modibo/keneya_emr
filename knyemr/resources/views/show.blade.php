@extends('layouts.template')
@section('content')           

    <div class="modal fade" id="patientModal" tabindex="-1" role="dialog" aria-labelledby="patientModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="patientModalLabel">Patient Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <h3>{{ $patient->fname }}</h3>
              <p><strong>F Name:</strong> {{ $patient->fname }}</p>
              <p><strong>L Name:</strong> {{ $patient->lname }}</p>
          </div>
        </div>
      </div>
    </div>
                
@endsection