<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link mt-4" href="{{url('student')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <a class="nav-link" href="{{url('student/course')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                My Course
                            </a>
                                                       
                            <a class="nav-link" href="{{url('student/assignment')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-file-lines"></i></div>
                                My Assignments
                            </a>

                            <a class="nav-link" href="{{url('student/test')}}">
                                <div class="sb-nav-link-icon"><i class="fa-regular fa-newspaper"></i></div>
                                My Tests
                            </a>

                            <a class="nav-link" href="{{url('student/certificate')}}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-award"></i></div>
                                My Certificate
                            </a>


                            <a class="nav-link" href="{{url('student/profile')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-address-card"></i></div>
                                Profile
                            </a>

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        {{session('studentName')}}
                    </div>
                </nav>
            </div>
            