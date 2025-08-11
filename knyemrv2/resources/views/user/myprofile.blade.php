@extends('layouts.template')
@section('content')

        <div class="card user-profile o-hidden mb-4">
            <div class="header-cover" style="background-image: url('{{ asset('tmp/assets/images/photo-wide-4.jpg') }}')"></div>
            <div class="user-info">
                <img class="profile-picture avatar-lg mb-2" src="{{ asset('tmp/assets/images/faces/user.png')}}" alt="">
                
                <table>
                    <tr>
                        <th scope="col"><h4 class="text-muted m-0">Prénom et Nom: </h4></th>
                        <th>&nbsp;  &nbsp;</th>
                        <th scope="col"><h4 class="text-muted m-0">{{ $c_user->name }}</h4></th>
                    </tr>
                    <tr>
                        <th scope="col"><h4 class="text-muted m-0">Nom D'utilisateur: </h4></th>
                        <th>&nbsp;  &nbsp;</th>
                        <th scope="col"><h4 class="text-muted m-0">{{ $c_user->user_name }}</h4></th>
                    </tr>
                    <tr>
                        <th scope="col"><h4 class="text-muted m-0">Email: </h4></th>
                        <th>&nbsp; &nbsp;</th>
                        <th scope="col"><h4 class="text-muted m-0">{{ $c_user->email }}</h4></th>
                    </tr>
                    <tr>
                        <th scope="col"><h4 class="text-muted m-0">Fonction: </h4></th>
                        <th>&nbsp;  &nbsp;</th>
                        <th scope="col"><h4 class="text-muted m-0">{{ $c_user->fonction }}</h4></th>
                    </tr>
                </table>
            </div>
            <br/>
            <div class="card-body">
                <ul class="nav nav-tabs profile-nav mb-4" id="profileTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active editprofileButton" id="timeline-tab" 
                            data-target="#userprofileEdit" 
                            data-toggle="modal" 
                            href="#userprofileEdit" 
                            role="tab" 
                            aria-controls="timeline" 
                            aria-selected="false"
                            data-userid="{{ $c_user->id }}" 
                            data-name="{{ $c_user->name }}" 
                            data-username="{{ $c_user->user_name }}" 
                            data-email="{{ $c_user->email }}" 
                            >Modifier Profile
                            
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link changeprofileCode" id="about-tab" 
                            data-toggle="modal" 
                            data-userid="{{ $c_user->id }}" 
                            data-target="#changeprofileCode" 
                            href="#changeprofileCode" 
                            role="tab" 
                            aria-controls="about" 
                            aria-selected="true">Changer le mot de passe
                        </a>
                    </li>
                </ul>
            </div>
        </div>


        <!-- edit Form Cat  -->
        <div class="modal fade" id="userprofileEdit" tabindex="-1" role="dialog" aria-labelledby="userprofilerEditLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="userprofileEditLabel"><b>Modifier mon profile</b></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {!! view("user.edit_profile_form")->render() !!} 
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit Form Cat End -->

        <!-- Change code  -->
        <div class="modal fade" id="changeprofileCode" tabindex="-1" role="dialog" aria-labelledby="changeprofileCodeLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeprofileCodeLabel"><b>Modifier mot de passe</b></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {!! view("user.user_passcode_form")->render() !!} 
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Change code End -->

@endsection