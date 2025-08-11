@extends('layouts.folder_itself')
@section('content')


<!--  display ordonance en fonction du jour
                 @foreach ($groupedDocuments as $date => $documents)
                     <h2>{{ $date }}</h2>
                     <ul>
                         @foreach ($documents as $document)
                             <li>{{ $document->drug_name }} - Quantity: {{ $document->drug_quantity }} - Doctor: {{ $document->doc_name }}</li>
                         @endforeach
                     </ul>
                 @endforeach       -->
            

@endsection