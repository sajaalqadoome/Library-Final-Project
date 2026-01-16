<div id="preloader" class="preloader-container">
    <div class="book">
        <div class="inner">
            <div class="left"></div>
            <div class="middle"></div>
            <div class="right"></div>
        </div>
        <ul>
            <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>
</div>

<div class="search-popup">
    <div class="search-popup-container">
        <form role="search" method="get" class="search-form" action="">
            <input type="search" id="search-form" class="search-field" placeholder="Type and press enter" value="" name="s" />
            <button type="submit" class="search-submit">
                <svg class="search"><use xlink:href="#search"></use></svg>
            </button>
        </form>
        <h5 class="cat-list-title">Browse Categories</h5>
        <ul class="cat-list">
            <li class="cat-list-item"><a href="#" title="Romance">Romance</a></li>
            <li class="cat-list-item"><a href="#" title="Thriller">Thriller</a></li>
            <li class="cat-list-item"><a href="#" title="Sci-fi">Sci-fi</a></li>
            <li class="cat-list-item"><a href="#" title="Cooking">Cooking</a></li>
            <li class="cat-list-item"><a href="#" title="Health">Health</a></li>
            <li class="cat-list-item"><a href="#" title="Lifestyle">Lifestyle</a></li>
            <li class="cat-list-item"><a href="#" title="Fiction">Fiction</a></li>
        </ul>
    </div>
</div>

<header id="header" class="site-header">
    <div class="top-info border-bottom d-none d-md-block ">
        <div class="container-fluid">
            <div class="row g-0"></div>
        </div>
    </div>
    <nav id="header-nav" class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('User/bookly-bookstore-free-website-template/images/main-logo.png') }}" class="logo">
            </a>
            <button class="navbar-toggler d-flex d-lg-none order-3 p-2" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <svg class="navbar-icon"><use xlink:href="#navbar-icon"></use></svg>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar" aria-labelledby="bdNavbarOffcanvasLabel">
                <div class="offcanvas-header px-4 pb-0">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('User/images/main-logo.png') }}" class="logo">
                    </a>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul id="navbar" class="navbar-nav text-uppercase justify-content-start justify-content-lg-center align-items-start align-items-lg-center flex-grow-1">
                        <li class="nav-item"><a class="nav-link me-4 active" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link me-4" href="{{ route('about') }}">About</a></li>
                        <li class="nav-item"><a class="nav-link me-4" href="{{ route('shop') }}">Shop</a></li>
                        <li class="nav-item"><a class="nav-link me-4" href="{{ route('blog') }}">Blogs</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link me-4 dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">Pages</a>
                            <ul class="dropdown-menu animate slide border">
                                <li><a href="{{ route('about') }}" class="dropdown-item fw-light">About <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('shop') }}" class="dropdown-item fw-light">Shop <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('product.single',1) }}" class="dropdown-item fw-light">Single Product <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('cart') }}" class="dropdown-item fw-light">Cart <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('checkout') }}" class="dropdown-item fw-light">Checkout <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('blog') }}" class="dropdown-item fw-light">Blog <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('post.single') }}" class="dropdown-item fw-light">Single Post <span class="badge bg-primary">Pro</span></a></li>
                                <li><a href="{{ route('contact') }}" class="dropdown-item fw-light">Contact <span class="badge bg-primary">Pro</span></a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link me-4" href="{{ route('contact') }}">Contact</a></li>
                        <li class="nav-item"><a class="nav-link text-decoration-underline me-4" href="https://templatesjungle.gumroad.com/l/bookly-bookstore-ecommerce-bootstrap-html-css-website-template" target="_blank">Get Pro</a></li>
                    </ul>
                    <div class="user-items d-flex">
                        <ul class="d-flex justify-content-end list-unstyled mb-0">
                            <li class="search-item pe-3"><a href="#" class="search-button"><svg class="search"><use xlink:href="#search"></use></svg></a></li>
                            <li class="pe-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    <svg class="user"><use xlink:href="#user"></use></svg>
                                </a>
                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header border-bottom-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="tabs-listing">
                                                    <nav>
                                                        <div class="nav nav-tabs d-flex justify-content-center" id="nav-tab" role="tablist">
                                                            <button class="nav-link text-capitalize active" id="nav-sign-in-tab" data-bs-toggle="tab" data-bs-target="#nav-sign-in">Sign In</button>
                                                            <button class="nav-link text-capitalize" id="nav-register-tab" data-bs-toggle="tab" data-bs-target="#nav-register">Register</button>
                                                        </div>
                                                    </nav>
                                                    <div class="tab-content" id="nav-tabContent">
                                                        <div class="tab-pane fade active show" id="nav-sign-in">
                                                            <div class="form-group py-3">
                                                                <label class="mb-2" for="sign-in">Username or email address *</label>
                                                                <input type="text" minlength="2" name="username" placeholder="Your Username" class="form-control w-100 rounded-3 p-3" required>
                                                            </div>
                                                            <div class="form-group pb-3">
                                                                <label class="mb-2" for="sign-in">Password *</label>
                                                                <input type="password" minlength="2" name="password" placeholder="Your Password" class="form-control w-100 rounded-3 p-3" required>
                                                            </div>
                                                            <label class="py-3">
                                                                <input type="checkbox" required="" class="d-inline">
                                                                <span class="label-body">Remember me</span>
                                                                <span class="label-body"><a href="#" class="fw-bold">Forgot Password</a></span>
                                                            </label>
                                                            <button type="submit" name="submit" class="btn btn-dark w-100 my-3">Login</button>
                                                        </div>
                                                        <div class="tab-pane fade" id="nav-register">
                                                            <div class="form-group py-3">
                                                                <label class="mb-2" for="register">Your email address *</label>
                                                                <input type="text" minlength="2" name="username" placeholder="Your Email Address" class="form-control w-100 rounded-3 p-3" required>
                                                            </div>
                                                            <div class="form-group pb-3">
                                                                <label class="mb-2" for="sign-in">Password *</label>
                                                                <input type="password" minlength="2" name="password" placeholder="Your Password" class="form-control w-100 rounded-3 p-3" required>
                                                            </div>
                                                            <label class="py-3">
                                                                <input type="checkbox" required="" class="d-inline">
                                                                <span class="label-body">I agree to the <a href="#" class="fw-bold">Privacy Policy</a></span>
                                                            </label>
                                                            <button type="submit" name="submit" class="btn btn-dark w-100 my-3">Register</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="wishlist-dropdown dropdown pe-3">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown"><svg class="wishlist"><use xlink:href="#heart"></use></svg></a>
                                <div class="dropdown-menu animate slide dropdown-menu-start dropdown-menu-lg-end p-3">
                                    <h4 class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-primary">Your wishlist</span>
                                        <span class="badge bg-primary rounded-pill">2</span>
                                    </h4>
                                    <ul class="list-group mb-3">
                                        <li class="list-group-item bg-transparent d-flex justify-content-between lh-sm">
                                            <div>
                                                <h5><a href="{{ route('product.single',1) }}">The Emerald Crown</a></h5>
                                                <small>Special discounted price.</small>
                                                <a href="#" class="d-block fw-medium text-capitalize mt-2">Add to cart</a>
                                            </div>
                                            <span class="text-primary">$2000</span>
                                        </li>
                                        <li class="list-group-item bg-transparent d-flex justify-content-between lh-sm">
                                            <div>
                                                <h5><a href="{{ route('product.single',1) }}">The Last Enchantment</a></h5>
                                                <small>Perfect for enlightened people.</small>
                                                <a href="#" class="d-block fw-medium text-capitalize mt-2">Add to cart</a>
                                            </div>
                                            <span class="text-primary">$400</span>
                                        </li>
                                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                                            <span class="text-capitalize"><b>Total (USD)</b></span>
                                            <strong>$1470</strong>
                                        </li>
                                    </ul>
                                    <div class="d-flex flex-wrap justify-content-center">
                                        <a href="#" class="w-100 btn btn-dark mb-1">Add all to cart</a>
                                        <a href="{{ route('cart') }}" class="w-100 btn btn-primary">View cart</a>
                                    </div>
                                </div>
                            </li>
                            <li class="cart-dropdown dropdown">
                                <a href="{{ route('cart') }}" class="dropdown-toggle" data-bs-toggle="dropdown">
                                    <svg class="cart"><use xlink:href="#cart"></use></svg><span class="fs-6 fw-light">(02)</span>
                                </a>
                                <div class="dropdown-menu animate slide dropdown-menu-start dropdown-menu-lg-end p-3">
                                    <h4 class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-primary">Your cart</span>
                                        <span class="badge bg-primary rounded-pill">2</span>
                                    </h4>
                                    <ul class="list-group mb-3">
                                        <li class="list-group-item bg-transparent d-flex justify-content-between lh-sm">
                                            <div>
                                                <h5><a href="{{ route('product.single',1) }}">Secrets of the Alchemist</a></h5>
                                                <small>High quality in good price.</small>
                                            </div>
                                            <span class="text-primary">$870</span>
                                        </li>
                                        <li class="list-group-item bg-transparent d-flex justify-content-between lh-sm">
                                            <div>
                                                <h5><a href="{{ route('product.single',1) }}">Quest for the Lost City</a></h5>
                                                <small>Professional Quest for the Lost City.</small>
                                            </div>
                                            <span class="text-primary">$600</span>
                                        </li>
                                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                                            <span class="text-capitalize"><b>Total (USD)</b></span>
                                            <strong>$1470</strong>
                                        </li>
                                    </ul>
                                    <div class="d-flex flex-wrap justify-content-center">
                                        <a href="{{ route('cart') }}" class="w-100 btn btn-dark mb-1">View Cart</a>
                                        <a href="{{ route('checkout') }}" class="w-100 btn btn-primary">Go to checkout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>=
    </nav>
</header>