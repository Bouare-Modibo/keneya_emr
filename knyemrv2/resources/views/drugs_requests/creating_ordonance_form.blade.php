@extends('layouts.folder_itself')
@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-transparent">
            <h4 class="text-center mb-0">Ordonnance pour <b style="color:red;">{{$patient->fname}} {{$patient->lname}}</b></h4>
        </div>
        <div class="card-body p-6">
            <form action="{{ route('validatedrugs') }}"  method="post">@csrf 
                <br/>  
                <table class="table" id="tableordonnance" >
                    <thead>
                        <tr>
                            <th scope="col">Médicament</th>
                            <th scope="col">Quantité</th>
                            <th scope="col">Dosage/Note</th>
                        </tr>
                    </thead>
                    <tbody>
        
                            <tr>
                                <th>
                                    <select name="inputs[0][drug]" class="form-control form-control-md" required>
                                        <option value="">-- Sélectionner un médicament --</option>
                                        @foreach($drugs as $drug)
                                            <option value="{{ $drug->id }}">{{ $drug->item_name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th><input type="number" name="inputs[0][quantity]" value="1" class="form-control form-control-md" autocomplete="off"  required></th>
                                <th><input type="text" name="inputs[0][dosage]" class="form-control form-control-md" autocomplete="off"  required></th>
                                <th>
                                    <button type="button" name="addbtn" id="addbtn" class="btn btn-success" >
                                            Ajouter ++
                                    </button>
                                </th>
                            </tr>
                    </tbody>
                </table>

                <input type="hidden" id="piid" name="patient_id" value="{{ $patient_id }}" >

                <br/>
                <div class="row justify-content-center">
                    <button id="" type="submit" class="btn btn-lg btn-primary">
                        Valider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

                <script>
                    var i = 0;
                    $('#addbtn').click(function(){
                        ++i;
                        $('#tableordonnance').append(
                            `<tr>
                                    <th>
                                        <select name="inputs[`+i+`][drug]" class="form-control form-control-md" required>
                                            <option value="">-- Sélectionner un médicament --</option>
                                            @foreach($drugs as $drug)
                                                <option value="{{ $drug->id }}">{{ $drug->item_name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th><input type="number" name="inputs[`+i+`][quantity]" value="1" class="form-control form-control-md" autocomplete="off"  required></th>
                                    <th><input type="text" name="inputs[`+i+`][dosage]" class="form-control form-control-md" autocomplete="off"  required></th>
                                    <th>
                                        <button type="button" class="btn table-danger removetabrow" >
                                                Supprimer
                                        </button>
                                    </th>
                            </tr>`
                        );

                    });

                    $(document).on('click', '.removetabrow', function(e) {
                        $(this).parents('tr').remove();

                    })

                    $(document).on('click', '#newdrugorderButton', function(e) {
                        e.preventDefault();

                        let pp = $(this).data('pid');
                        $('#piid').val(pp);
                        console.log("try and try " + pp);
                    })
                </script>

@endsection
