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
    <link rel="icon" href="{{ asset('tmp/assets/images/hlogo.png')}}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('tmp/assets/styles/vendor/perfect-scrollbar.css')}}">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css' />
                                                                              
    <!-- Boot  -->
    <link rel='stylesheet' href='https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css' />
    <!-- Boot  -->
    
    <!-- Sweet Alert  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Sweet Alert End  -->

    <style>
        body {
            font-family: "Trirong", sans-serif;
        }

        .main-content-wrap {
            background: #f8f8f8!important;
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

        .pulse {
            content:"";
            display: block;
            border-radius: 50%;
            position: absolute!important;
            background: red;
            animation: pulse 2s ease-out infinite!important;   
            height: 80px;          
        }

        .pulse:before {
            animation: pulse 2s ease-out infinite!important;             
        }
        
        @keyframes pulse {
            100% {
                transform: scale(1.4); /* seeting back to initial size */
                opacity: 0;
            }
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
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color:red;">Se Déconnecter</a>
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
                        <a class="nav-item-hold" href="{{route('home')}}">
                            <i class="nav-icon i-Bar-Chart"></i>
                            <span class="nav-text">Tableau de Bord</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                <!-- Admin Start -->
                @if(Auth::user()->role_id == 1)
                        <!-- Admin Start -->
                        
                        <li class="nav-item" data-item="admin_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Male"></i>
                                <span class="nav-text">Administrateur</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <li class="nav-item" data-item="admin_revenu">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Money"></i>
                                <span class="nav-text">Revenu</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <li class="nav-item" data-item="admin_expenses">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Bar-Chart"></i>
                                <span class="nav-text">Dépenses</span>
                            </a>
                            <div class="triangle"></div>
                        </li>


                        <!-- Admin End -->

                @elseif(Auth::user()->role_id == '2') <!-- Admin End -->

                        <!-- Doctor Start -->
                        <li class="nav-item" data-item="doc_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Doctor"></i>
                                <span class="nav-text">Praticien</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- Doctor End -->

                @elseif(Auth::user()->role_id == '3') <!-- Doctor End -->

                        <!-- Nurse Start -->
                        <li class="nav-item" data-item="nurse_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Computer-Secure"></i>
                                <span class="nav-text">Infirmier</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <li class="nav-item" >
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Money-2"></i>
                                <span class="nav-text">Factures</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- Nurse End -->
                @elseif(Auth::user()->role_id == '4') <!-- Nurse End -->

                        <!-- Cashier Start -->

                        <li class="nav-item" data-item="cashier_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Computer-Secure"></i>
                                <span class="nav-text">Caissier</span>
                            </a>
                            <div class="triangle"></div>
                        </li>
                        
                        <li class="nav-item" data-item="cashier_expenses">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Bar-Chart"></i>
                                <span class="nav-text">Dépenses</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- Cashier End -->

                @elseif(Auth::user()->role_id == 5) <!-- Cashier End -->

                        <!-- Receptionist Start -->
                        <li class="nav-item" data-item="receptionist_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Computer-Secure"></i>
                                <span class="nav-text">Réceptionniste</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Dollar"></i>
                                <span class="nav-text">Factures</span>
                            </a>
                            <div class="triangle"></div>
                        </li>


                        <!-- Receptionist End -->

                @elseif(Auth::user()->role_id == 6) <!-- Receptionist End -->

                        <!-- Store Start -->
                        <li class="nav-item" data-item="store_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Suitcase"></i>
                                <span class="nav-text">Pharmacie</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <li class="nav-item" data-item="expiring_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Remove-Cart"></i>
                                <span class="nav-text">Médicaments Expirant</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- @if(empty($lowitems))
                            
                            <li class="nav-item pulse"> 
                                <br>
                                <div class="triangle"></div>
                            </li>
                        @else
                            
                        @endif -->
                        <li class="nav-item">
                            <a class="nav-item-hold" href="{{route('low-stock')}}">
                                <i class="nav-icon i-Bell"></i>
                                <span class="nav-text ">Low Stock</span>
                    
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- Store End -->
             
                @elseif(Auth::user()->role_id == 7) <!-- Store End -->

                        <!-- Laboratoire Start -->

                        <li class="nav-item" data-item="laboratoire_actions">
                            <a class="nav-item-hold" href="#">
                                <i class="nav-icon i-Suitcase"></i>
                                <span class="nav-text">Lab</span>
                            </a>
                            <div class="triangle"></div>
                        </li>

                        <!-- Laboratoire End -->

                @endif 
                </ul>
            </div>

            <div class="sidebar-left-secondary rtl-ps-none shadow-lg" data-perfect-scrollbar data-suppress-scroll-x="true">
                <!-- Submenu Admin -->
                <ul class="childNav" data-parent="admin_actions">

                    <li class="nav-item">
                        <a href="{{route('sercive_categories')}}">
                            <i class="nav-icon i-File"></i>
                            <span class="item-name">Service Categories</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('nos_sercives')}}">
                            <i class="nav-icon i-Split-Vertical"></i>
                            <span class="item-name">Services</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('nos_sercives_price')}}">
                            <i class="nav-icon i-Receipt-4"></i>
                            <span class="item-name">Services prix</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('payment-types')}}">
                            <i class="nav-icon i-Receipt"></i>
                            <span class="item-name">Methodes Paiement</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('users_roles')}}">
                            <i class="nav-icon i-File-Clipboard-Text--Image"></i>
                            <span class="item-name">Roles</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('users')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Utilisateurs</span>
                        </a>
                    </li>
                    
                </ul>

                <ul class="childNav" data-parent="admin_revenu">
                    <li class="nav-item">
                        <a href="{{route('our_incomes')}}">
                            <i class="nav-icon i-Money-2"></i>
                            <span class="item-name">Revenu General</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('pharmacy_incomes')}}">
                            <i class="nav-icon i-Money"></i>
                            <span class="item-name">Revenu Pharmacie</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('patients_list_income')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Revenu Par Patient</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('bills_paid') }}">
                            <i class="nav-icon i-Receipt"></i>
                            <span class="item-name">Revenu pour la consultation</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('revenu_lab') }}">
                            <i class="nav-icon i-Sand-watch"></i>
                            <span class="item-name">Revenu pour Laboratoire</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('revenu_radio') }}">
                            <i class="nav-icon i-Pie-Chart"></i>
                            <span class="item-name">Revenu pour Radiographie</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('doctor_list') }}">
                            <i class="nav-icon i-Doctor"></i>
                            <span class="item-name">Docteur Consultation</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('bills_unpaid') }}">
                            <i class="nav-icon i-Close-Window"></i>
                            <span class="item-name">Tickets non payés</span>
                        </a>
                    </li>
                </ul>

                <ul class="childNav" data-parent="admin_expenses">
                    <li class="nav-item">
                        <a href="{{ route('nos-depenses') }}">
                            <i class="nav-icon i-Sand-watch"></i>
                            <span class="item-name">Nos Dépenses</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('rapport-depenses') }}">
                            <i class="nav-icon i-Receipt"></i>
                            <span class="item-name">rapport Dépenses</span>
                        </a>
                    </li>
                </ul>

                <!-- Submenu Admin End -->

                <!-- Submenu Reception -->
                <ul class="childNav" data-parent="receptionist_actions">
                   <!-- <li class="nav-item">
                        <a href="{{route('patients_index')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients</span>
                        </a>
                    </li> -->

                    <li class="nav-item">
                        <a href="{{route('patients_index')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('all-appointments-rec')}}">
                            <i class="nav-icon i-Clock"></i>
                            <span class="item-name">Rendez-vous</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{route('admissions')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Hospitalisés</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('dischargedpatients')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Liberés</span>
                        </a>
                    </li>
                </ul>
                <!-- Submenu End -->

                <!-- Submenu Cashier -->
                <ul class="childNav" data-parent="cashier_actions">
                    <li class="nav-item">
                        <a href="{{route('bills_index')}}">
                            <i class="nav-icon i-Money-2"></i>
                            <span class="item-name">Factures</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('bills_paid') }}">
                            <i class="nav-icon i-Receipt"></i>
                            <span class="item-name">Revenu pour la consultation</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('revenu_lab') }}">
                            <i class="nav-icon i-Sand-watch"></i>
                            <span class="item-name">Revenu pour Laboratoire</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('revenu_radio') }}">
                            <i class="nav-icon i-Pie-Chart"></i>
                            <span class="item-name">Revenu pour Radiographie</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('doctor_list') }}">
                            <i class="nav-icon i-Doctor"></i>
                            <span class="item-name">Docteur Consultation</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('bills_unpaid') }}">
                            <i class="nav-icon i-Close-Window"></i>
                            <span class="item-name">Tickets non payés</span>
                        </a>
                    </li>

                </ul>

                <ul class="childNav" data-parent="cashier_expenses">
                    <li class="nav-item">
                        <a href="{{ route('nos-depenses') }}">
                            <i class="nav-icon i-Sand-watch"></i>
                            <span class="item-name">Nos Dépenses</span>
                        </a>
                    </li>
                </ul>
                <!-- Submenu Cashier End -->

                <!-- Submenu Nurse -->
                <ul class="childNav" data-parent="nurse_actions">

                    <li class="nav-item">
                        <a href="{{route('assigned_patients')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Attribué</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('nurse-signes-vitaux')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Signes Vitaux</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('all-appointments-rec')}}">
                            <i class="nav-icon i-Clock"></i>
                            <span class="item-name">Rendez-vous</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admissions')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Hospitalisés</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('dischargedpatients')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Liberés</span>
                        </a>
                    </li>
                </ul>
                <!-- Submenu Nurse End -->

                <!-- Submenu Doc -->
                <ul class="childNav" data-parent="doc_actions">
                    <li class="nav-item">
                        <a href="{{route('assigned_patients_doc')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Attribué</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('my-appointments')}}">
                            <i class="nav-icon i-Clock"></i>
                            <span class="item-name">Rendez-vous</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('admissions')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Hospitalisés</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('dischargedpatients')}}">
                            <i class="nav-icon i-MaleFemale"></i>
                            <span class="item-name">Patients Liberés</span>
                        </a>
                    </li>
                </ul>
                <!-- Submenu Doc End -->

                <!-- Submenu Store -->
                <ul class="childNav" data-parent="store_actions">
                    <li class="nav-item">
                        <a href="{{route('dosage-form')}}">
                            <i class="nav-icon i-Filter-2"></i>
                            <span class="item-name">Formes Posologiques</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('all-items')}}">
                            <i class="nav-icon i-Betvibes"></i>
                            <span class="item-name">Voir/Ajouter Articles</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('out-of-stock-items')}}">
                            <i class="nav-icon i-Betvibes"></i>
                            <span class="item-name">Rupture De Stock</span>
                        </a>
                    </li>

                </ul>

                <ul class="childNav" data-parent="expiring_actions">
                    <li class="nav-item">
                        <a href="{{route('expiring-drugs')}}">
                            <i class="nav-icon i-Arrow-Circle"></i>
                            <span class="item-name">Médicaments Expirant</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('expired-drugs')}}">
                            <i class="nav-icon i-Danger"></i>
                            <span class="item-name">Médicaments Périmés</span>
                        </a>
                    </li>
                </ul>
                <!-- Submenu Store End -->

                <!-- Laboratoire Start -->
                <ul class="childNav" data-parent="laboratoire_actions">

                    <li class="nav-item">
                        <a href="{{route('lab-requests')}}">
                            <i class="nav-icon i-Arrow-Circle"></i>
                            <span class="item-name">Demandes de laboratoire</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('all-lab-requests')}}">
                            <i class="nav-icon i-Book"></i>
                            <span class="item-name">demandes/Resultats</span>
                        </a>
                    </li>

                </ul>
                <!-- Laboratoire End -->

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
                            <strong class="text-capitalize">Erreur!</strong> {{ session('error') }}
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

    @include('layouts.template_js');


</body>

</html>