
        <form action="{{ route('files.store.labresult')}}"  method="post" enctype="multipart/form-data">@csrf 
            <h2>Charger le resultat</h2>   
            <br/>          
            <div class="form-group">
                <input type="file" id="as_myfile" name="myfile" accept=".pdf,image/*" required>
            </div>
            <input type="text" id="as_lab_request_id" name="lab_request_id" required>
            <br/>
            <div class="row justify-content-center">
                <button id="" type="submit" class="btn btn-lg btn-primary">
                    Valider
                </button>
            </div>
        </form>