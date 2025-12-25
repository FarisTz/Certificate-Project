    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="{{ Request::is('dashboard*')? 'nav-link active':'nav-link'}}" href="{{ url('/dashboard') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <a class="{{ Request::is('department*')? 'nav-link active':'nav-link'}}" href="{{ route('all.department') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                                Department
                            </a>
                            <a class="{{ Request::is('course*')? 'nav-link active':'nav-link'}}" href="{{ route('all.course') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Course
                            </a>
                            
                             <a class="{{ Request::is('college*')? 'nav-link active':'nav-link'}}" href="{{ route('all.college') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-university"></i></div>
                                College
                            </a>
                            <a class="{{ Request::is('student*')? 'nav-link active':'nav-link'}}" href="{{ route('all.student') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-user-graduat"></i></div>
                                Student
                            </a>
                             <a class="{{ Request::is('certificate*')? 'nav-link active':'nav-link'}}" href="{{ route('all.certificate') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-certificate"></i></div>
                                Certificates
                            </a>

                        </div>
                    </div>

                </nav>
