<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Side Menu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="{{ route('home') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-light.png') }}" alt="" height="24">
                    </span>
                </a>
                <a href="{{ route('home') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="" height="24">
                    </span>
                </a>
            </div>

            <ul id="side-menu">
                <li class="menu-title">Menu</li>
                <li>
                    <a href="{{ route('dashboard') }}" data-bs-toggle="collapse">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>
                <li>
                    <a href="#sidebarReviews" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Reviews </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarReviews">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('reviews.all') }}" class="tp-link">All Reviews</a>
                            </li>
                            <li>
                                <a href="{{ route('reviews.add') }}" class="tp-link">Add Review</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarSlider" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Slider </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarSlider">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('slider.get') }}" class="tp-link">Edit Slider</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarFeatures" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Features Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarFeatures">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('features.all') }}" class="tp-link">All Features</a>
                                <a href="{{ route('features.add') }}" class="tp-link">Add Feature</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarClarifies" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Clarifies </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarClarifies">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('clarify.get') }}" class="tp-link">Edit Clarifies</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarUsability" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Usability </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarUsability">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('usability.get') }}" class="tp-link">Edit Usability</a>
                            </li>
                            <li>
                                <a href="{{ route('usability.items.all') }}" class="tp-link">Usability Items</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarFaq" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> FAQ Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarFaq">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('faq.all') }}" class="tp-link">All FAQs</a>
                                <a href="{{ route('faq.add') }}" class="tp-link">Add FAQ</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarTeam" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Team Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarTeam">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('team.all') }}" class="tp-link">All Team</a>
                                <a href="{{ route('team.add') }}" class="tp-link">Add Team</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarAbout" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> About Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAbout">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('about.get') }}" class="tp-link">About</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarBlog" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Blog Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBlog">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('blog.category.all') }}" class="tp-link">Categories</a>
                                <a href="{{ route('blog.all') }}" class="tp-link">Blogs</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="#sidebarContactUs" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Contact Us Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarContactUs">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('contact.us.messages.all') }}" class="tp-link">Messages</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        <!-- End Sidebar -->
        <div class="clearfix"></div>
    </div>
</div>
