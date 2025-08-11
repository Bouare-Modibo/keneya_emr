
    <form action="{{ route('role_create') }}"  method="post">@csrf 
                                            
        <div class="form-group">
            <label for="name" class="control-label mb-1"><h5>Role (Nom)</h5></label>
            <input type="text" name="name" class="form-control form-control-lg" required >
                @if($errors->has('name'))
                    <span class="text-danger">{{$errors->first('name')}}</span>
                @endif
        </div>

        <br/>
        <div class="row justify-content-center">
            <button type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>
    </form>