


    <form action="{{route('outsidepres_update')}}" method="post">@csrf
        
            <div class="form-group">
                <label for="content" class="control-label mb-1"><h5>Contenu</h5></label>
                <textarea name="content" id="idcontent" class="form-control" cols="50" rows="15" required></textarea>
            </div>

            <input type="hidden" id="idpres" name="pres_id">


        <div class="row justify-content-center">
            <button id="" type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>

    </form>