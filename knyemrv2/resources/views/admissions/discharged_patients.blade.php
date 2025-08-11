@extends('layouts.template')
@section('content')

            <style>

            </style>


            <h1 style="text-align:center;">Patients Liberés</h1>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                <div class="card mb-4">

                        <div class="card-body p-6">

							<div class="table-responsive">
                                <table class="table tableadmissions table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">No Patient</th>
                                            <th scope="col">Patient</th>
                                            <th scope="col">Jours</th>
                                            <th scope="col">Liberé Par</th>
                                            <th scope="col">Date</th>
                                            @if((Auth::user()->role_id == 2) || (Auth::user()->role_id == 3))
                                                <th scope="col"></th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($admissions as $key => $admission)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $admission->patient_no }}</th>
                                                <th>{{ $admission->fname }}  {{ $admission->lname }}</th>
                                                <th>{{ $admission->admission_days }}</th>
                                                <td>{{ $admission->ad_by }}</td>
                                                <td>{{ $admission->created_at }}</td>
                                                @if((Auth::user()->role_id == 2) || (Auth::user()->role_id == 3))
                                                    <td>   
                                                        <button type="button"  class="btn btn-link" 
                                                            data-toggle="modal"
                                                            data-pid="{{$admission->id}}" 
                                                            id="dischargenoteButton"
                                                            data-target="#dischargenoteModal" >
                                                                Voir Note
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $admissions->links() !!}
                            </div>
							
                        </div>
                </div>
            </div>

            <!-- discharge note  -->
                <div class="modal fade" id="dischargenoteModal" tabindex="-1" role="dialog"   aria-labelledby="dischargenoteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="dischargenoteModalLabel"><b>Note de libération</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("admissions.show_dis_note")->render() !!} 
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- discharge note End  -->
       

@endsection