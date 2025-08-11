<table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Numero</th>

                                            <th scope="col">Heure d'arrivée</th>
                                            <th scope="col"></th>
                                            <th scope="col" colspan="2">Actions</th>
                                            <th scope="col">Rendez-vous</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)

                                            <input type="hidden" id="p_id" name="p_id" value="{{ $patient->id }}" >
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td class="btn-warning"><a href = "#" id="{{ $patient->id }}" class="showPatient" data-toggle="modal" data-target="#patientShow"><b style="color:#003473">{{ $patient->fname }}  {{ $patient->lname }} </b></a></td>
                                                <td>{{ $patient->number }}</td>
                                                <td>{{ $patient->created_at }}</td>
                                                <td>
                                                    @if($patient->assign_status == "1")
                                                        <button type="button" id="assignButton" iddd="{{ $patient->id }}" class="btn btn-info " data-toggle="modal" data-target="#patientAssign">
                                                            Re-Attribuer
                                                        </button>
                                                    @else
                                                        <button type="button" id="assignButton" iddd="{{ $patient->id }}" class="btn btn-info " data-toggle="modal" data-target="#patientAssign">
                                                            Attribuer
                                                        </button>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-success" id="editButton" idd="{{ $patient->id }}" data-toggle="modal" data-target="#patientEdit">
                                                        <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" id="deleteButton" data-id="{{ $patient->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary ">
                                                       Rendez-vous
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $patients->links() !!}