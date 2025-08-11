@extends('layouts.template')
@section('content')           
                                <table id="patients_list_bills" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Full Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($patients as $key => $patient)

                                        <tr>
                                            <td scope="row">{{ ($key + 1) }}</td>
                                            <td><a href = "#" id="{{ $patient->id }}" class="showPatient" data-toggle="modal" data-target="#patientShow">{{ $patient->fname }}  {{ $patient->lname }} </a></td>
                                            <td scope="row"><a href="#patient-modal" class="btn" data-toggle="modal" data-id="{{ $patient->id }}">View Details</a></td>
                                            <td scope="row"><a href="{{ route('testshow', $patient->id) }}" data-toggle="modal" data-target="#patientModal">View {{ $patient->id }}</a></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>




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