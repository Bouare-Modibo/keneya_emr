<!DOCTYPE html>
<html lang="en" dir="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keneya</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=AQUILONE|Trirong">
 <!--   <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet"> -->
    <link id="gull-theme" rel="stylesheet" href="{{ asset('tmp/assets/styles/css/themes/lite-blue.min.css')}}">
	
    <link rel="stylesheet" href="{{ asset('tmp/assets/styles/vendor/perfect-scrollbar.css')}}">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css' />
                                                                              
    <!-- Boot  -->
    <link rel='stylesheet' href='https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css' />
    <!-- Boot  -->
    
    <!-- Sweet Alert  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Sweet Alert End  -->

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        body {
        font-family: "Trirong", sans-serif;
        }

        .van_grad1 {
            background-image: linear-gradient(to top right, #09203f 0%, #537895 100%);
            /* background-image: linear-gradient(to top right, rgb(105,120,99), rgb(105,155,84), rgba(68,148,172)); */
            color:#fff;
            width: 80%;
            margin-left: auto;
            height: 95%;
        }
        

        .van_grad2 {
            background-image: linear-gradient(to top right, #3ab5b0 0%, #3d99be 31%, #56317a 100%);
            /* background-image: linear-gradient(to top right, rgba(205,76,142, 1), rgba(157,82,180,1), rgba(142,84,191,1), rgba(49,81,141,1)); */
            color:#fff;
            width: 80%;
            height: 95%;
        }

        .main-content-wrap {
            background: #f8f8f8!important;
        }

        .van_center{
            text-align:center!important;
        }

        .btn-warning {
            color: #0b192b;
            background-color: #a57b00;
            border-color: #ffc107;
        }

        
        .shadow-sm {
            box-shadow: 0 0.125rem 1.25rem rgba(43, 55, 72, 0.4)!important;
        }

        .shadow {
            box-shadow: 0 3px 12px 1px rgba(43, 55, 72, 0.15)!important;
        }

        .shadow-lg {
            box-shadow: 0 1rem 3rem rgba(43, 55, 72, 0.25)!important;
        }

        .van-search {
            position: right!important;
            width: 30%;
        }

        .leftone_modibo{
            text-align: left!important;
        }

        .section_section_modibo {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
        }

        .grid-container_modibo {
            display: grid;
            align-content: space-evenly;
            grid-template-columns: auto auto auto;
            gap: 10px;
            background-color: #FFF;
        }

        .grid-container_modibo > div {
            background-color: rgba(255, 255, 255, 0.8);
            text-align: center;
            padding: 20px 1px;
            font-size: 15px;
        }
    </style>
</head>

<body class="text-left">
   <!--  <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>  -->
   <script src="{{ asset('tmp/assets/styles/jquery-3.6.3.min.js')}}"></script>
    <!-- Pre Loader Strat  -->
    <div class='loadscreen' id="preloader">
        <div class="loader spinner-bubble spinner-bubble-primary"> </div>
    </div>
    <!-- Pre Loader end  -->
    <div class="app-admin-wrap layout-sidebar-large clearfix">
        <div class="main-header">
            <div class="logo">
                <img src="{{ asset('tmp/assets/images/hlogo.png')}}" alt="">
            </div>

            <div class="menu-toggle">
                <div></div>
                <div></div>
                <div></div>
            </div>
			
			
			<div class="d-flex align-items-center">

			</div>
			
			
            <div style="margin: auto"></div>

            <div class="header-part-right">
                <!-- Full screen toggle -->
                <i class="i-Full-Screen header-icon d-none d-sm-inline-block" data-fullscreen></i>
				<i><b>{{Auth::user()->user_name}}</b></i>
                <!-- User avatar dropdown -->
                <div class="dropdown">

				
                    <div class="user col align-self-end">
                        <img src="{{ asset('tmp/assets/images/faces/user.png')}}" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
						
                            <div class="dropdown-header">
                                <i class="i-Lock-User mr-1"></i> {{Auth::user()->user_name}}
                            </div>
                            <a href="{{ route('my_profile') }}" class="dropdown-item">Mon Profile</a>
                            <a class="dropdown-item" href="{{ route('logout') }}" 
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"  style="color:red;">Se Déconnecter</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
				
            </div>

        </div>

        <!-- header top menu end -->

        <div class="side-content-wrap">
            <div class=" sidebar-left open rtl-ps-none shadow-sm" data-perfect-scrollbar data-suppress-scroll-x="true">
                <ul class="navigation-left">

                    <li class="nav-item">
                        @if(Auth::user()->role_id == 2)
                            <a class="nav-item-hold" href="{{ route('assigned_patients_doc') }}">
                                <i class="nav-icon i-Back1"></i>
                                <span class="nav-text">Retour</span>
                            </a>
                        @elseif(Auth::user()->role_id == 3)
                            <a class="nav-item-hold" href="{{ route('assigned_patients') }}">
                                <i class="nav-icon i-Back1"></i>
                                <span class="nav-text">Retour</span>
                            </a>
                        @else
                            <a class="nav-item-hold" href="#" id="goBackLink">
                                <i class="nav-icon i-Back1"></i>
                                <span class="nav-text">Retour</span>
                            </a>
                        @endif

                        <div class="triangle"></div>
                    </li>

                    <!-- Receptionist Start -->
                    <li class="nav-item" data-item="receptionist_actions">
                        <a class="nav-item-hold" href="#">
                            <i class="nav-icon i-Betvibes"></i>
                            <span class="nav-text">Documents Cliniques</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    <!-- Receptionist End -->

                    <li class="nav-item" data-item="ordo_actions">
                        <a class="nav-item-hold" href="#">
                            <i class="nav-icon i-First-Aid"></i>
                            <span class="nav-text">Ordonnance</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" data-item="lab_actions">
                        <a class="nav-item-hold" href="#">
                            <i class="nav-icon i-Sand-watch-2"></i>
                            <span class="nav-text">Laboratoire</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-item-hold" href="./">
                            <i class="nav-icon i-Bar-Chart"></i>
                            <span class="nav-text">Radiographie</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-item-hold" href="./">
                            <i class="nav-icon i-Money-2"></i>
                            <span class="nav-text">Factures</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                </ul>
            </div>

            <div class="sidebar-left-secondary rtl-ps-none shadow-lg" data-perfect-scrollbar data-suppress-scroll-x="true">

                <!-- Submenu Reception -->
                <ul class="childNav" data-parent="receptionist_actions">
                   <!-- <li class="nav-item">
                        <a href="{{route('patients_index')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients</span>
                        </a>
                    </li> -->

                    <li class="nav-item">
                        <a  href="{{ route('open-patient-folder') }}"
                            onclick="event.preventDefault(); document.getElementById('profile-page').submit();">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Profile du patient</span>
                        </a>
                        <form id="profile-page" action="{{ route('open-patient-folder') }}" method="POST">
                                @csrf
                                <input type="hidden" name="patient_id" value="{{ $patient_id }}">
                        </form>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('clinic-documents', $patient_id)}}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name">Documents du patient</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('patient-vitals', $patient_id)}}">
                            <i class="nav-icon i-Pulse"></i>
                            <span class="item-name">Signes Vitaux</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('admission', $patient_id)}}">
                            <i class="nav-icon i-Ambulance"></i>
                            <span class="item-name">Admission</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('get-all-documents', $patient_id)}}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name" style="color:#722F37;">Obtenir Son Document</span>
                        </a>
                    </li>
                </ul>

                <!-- ordonnance  -->
                <ul class="childNav" data-parent="ordo_actions">

                    <li class="nav-item">
                        <a href="{{ route('patient-medications-today', $patient_id) }}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name">Nouvelle Ordonnances</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('patient-medications', $patient_id) }}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name">Ordonnances antérieures</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('patient-prescriptions', $patient_id) }}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name">Ordonnance Extérieure</span>
                        </a>
                    </li>

                </ul>


                <!-- ordonnance  -->
                <ul class="childNav" data-parent="lab_actions">

                    <li class="nav-item">
                        <a href="{{ route('patient-examens', $patient_id) }}">
                            <i class="nav-icon i-Files"></i>
                            <span class="item-name">Examens<br>Resultats</span>
                        </a>
                    </li>

                </ul>

                <!-- Submenu End -->

            </div>
            <div class="sidebar-overlay"></div>
        </div>
        <!--=============== Left side End ================-->


		<!-- ============ Body content start ============= -->
        <!-- ============ Body content start ============= -->
        <div class="main-content-wrap sidenav-open d-flex flex-column">

            <div class="breadcrumb">
                <h1 class="mr-2">Version 1</h1>
                <ul>
                    <li><a href="">Dashboard</a></li>
                    <li>Version 1</li>
                </ul>
            </div>

            <div class="separator-breadcrumb border-top"></div>


            <div class="row">
                <div class="col-md-12">
                    @if(Session::has('success'))
                        <div class="alert alert-card alert-success" role="alert">
                            <strong class="text-capitalize">Success!</strong> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(Session::has('message'))
                        <div class="alert alert-card alert-success" role="alert">
                            <strong class="text-capitalize">Success!</strong> {{ session('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(Session::has('error'))
                        <div class="alert alert-card alert-danger" role="alert">
                            <strong class="text-capitalize">Danger!</strong> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!--Content Start-->
            
                @yield("content")

            <!--Content End-->

            <!-- Footer Start -->
            <div class="flex-grow-1"></div>
            <div class="app-footer">

                <div class="footer-bottom border-top pt-3 d-flex flex-column flex-sm-row align-items-center">
				<br/>
                    <a class="text-black" href="#" target="_blank"><b>SmartCode Software</b></a>
                    <span class="flex-grow-1"></span>
				<br/>
                </div>
            </div>
            <!-- fotter end -->
        </div>
        <!-- ============ Body content End ============= -->
    </div>
    <!--=============== End app-admin-wrap ================-->

    <script>


        // var goBackLink = document.getElementById('goBackLink');

        // goBackLink.addEventListener('click', function(event) {
        //     event.preventDefault(); 
        //     history.back(); 
        // });
    </script>

    @include('layouts\template_js');


</body>

</html>