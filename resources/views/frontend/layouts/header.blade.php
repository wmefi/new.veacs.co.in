<header class="position-absolute w-100 sm-position-relative transparent-header">
    <div class="navbar-default">
        <div class="top-search bg-black-opacity-light">
            <div class="container lg-container">
                <form class="search-form" action="search.html" method="GET" accept-charset="utf-8">
                    <div class="input-group">
                        <span class="input-group-addon cursor-pointer">
                            <button class="search-form_submit fas fa-search text-white" type="submit"></button>
                        </span>
                        <input type="text" class="search-form_input form-control" name="s" autocomplete="off"
                            placeholder="Type & hit enter...">
                        <span class="input-group-addon close-search"><i class="fas fa-times mt-2"></i></span>
                    </div>
                </form>
            </div>
        </div>
        <div class="container lg-container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-12">
                    <div class="menu_area alt-font">
                        <nav class="navbar navbar-expand-lg navbar-light p-0">
                            <div class="navbar-header navbar-header-custom">
                                <a href="javascript:void(0)" class="navbar-brand inner-logo">
                                    <img id="logo" src="{{ asset('frontend/assets/img/logos/logo_big.png')  }}"
                                        alt="logo">
                                </a>
                            </div>
                            <div class="navbar-toggler"></div>
                            <ul class="navbar-nav ms-auto" id="nav" style="text-align: justify;">
                                <li><a href="{{ route('home') }}">Home</a>
                                </li>
                                <li><a href="{{ route('aboutUs') }}">About Us</a></li>
                                <li><a href="{{ route('liveCmes') }}">Live CMEs</a>
                                </li>
                                <li><a href="{{ route('sevices') }}">Services</a>
                                </li>
                                <li><a href="{{ route('photos') }}">Gallery</a>
                                </li>
                                <li><a href="{{ route(name: 'contactUs') }}">Contact</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
