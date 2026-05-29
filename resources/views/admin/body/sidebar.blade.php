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
                <li class="menu-title">Pages</li>
                <li>
                    <a href="#sidebarAuth" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Authentication </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAuth">
                        <ul class="nav-second-level">
                            <li>
                                <a href="auth-lock-screen.html" class="tp-link">Lock Screen</a>
                            </li>
                            <li>
                                <a href="auth-confirm-mail.html" class="tp-link">Confirm Mail</a>
                            </li>
                            <li>
                                <a href="email-verification.html" class="tp-link">Email Verification</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#sidebarError" data-bs-toggle="collapse">
                        <i data-feather="alert-octagon"></i>
                        <span> Error Pages </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarError">
                        <ul class="nav-second-level">
                            <li>
                                <a href="error-404.html" class="tp-link">Error 404</a>
                            </li>
                            <li>
                                <a href="error-500.html" class="tp-link">Error 500</a>
                            </li>
                            <li>
                                <a href="error-503.html" class="tp-link">Error 503</a>
                            </li>
                            <li>
                                <a href="error-429.html" class="tp-link">Error 429</a>
                            </li>
                            <li>
                                <a href="offline-page.html" class="tp-link">Offline Page</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="menu-title mt-2">General</li>
                <li>
                    <a href="#sidebarBaseui" data-bs-toggle="collapse">
                        <i data-feather="package"></i>
                        <span> Components </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBaseui">
                        <ul class="nav-second-level">
                            <li>
                                <a href="ui-accordions.html" class="tp-link">Accordions</a>
                            </li>
                            <li>
                                <a href="ui-alerts.html" class="tp-link">Alerts</a>
                            </li>
                            <li>
                                <a href="ui-badges.html" class="tp-link">Badges</a>
                            </li>
                            <li>
                                <a href="ui-breadcrumb.html" class="tp-link">Breadcrumb</a>
                            </li>
                            <li>
                                <a href="ui-buttons.html" class="tp-link">Buttons</a>
                            </li>
                            <li>
                                <a href="ui-cards.html" class="tp-link">Cards</a>
                            </li>
                            <li>
                                <a href="ui-collapse.html" class="tp-link">Collapse</a>
                            </li>
                            <li>
                                <a href="ui-dropdowns.html" class="tp-link">Dropdowns</a>
                            </li>
                            <li>
                                <a href="ui-video.html" class="tp-link">Embed Video</a>
                            </li>
                            <li>
                                <a href="ui-grid.html" class="tp-link">Grid</a>
                            </li>
                            <li>
                                <a href="ui-images.html" class="tp-link">Images</a>
                            </li>
                            <li>
                                <a href="ui-list.html" class="tp-link">List Group</a>
                            </li>
                            <li>
                                <a href="ui-modals.html" class="tp-link">Modals</a>
                            </li>
                            <li>
                                <a href="ui-placeholders.html" class="tp-link">Placeholders</a>
                            </li>
                            <li>
                                <a href="ui-pagination.html" class="tp-link">Pagination</a>
                            </li>
                            <li>
                                <a href="ui-popovers.html" class="tp-link">Popovers</a>
                            </li>
                            <li>
                                <a href="ui-progress.html" class="tp-link">Progress</a>
                            </li>
                            <li>
                                <a href="ui-scrollspy.html" class="tp-link">Scrollspy</a>
                            </li>
                            <li>
                                <a href="ui-spinners.html" class="tp-link">Spinners</a>
                            </li>
                            <li>
                                <a href="ui-tabs.html" class="tp-link">Tabs</a>
                            </li>
                            <li>
                                <a href="ui-tooltips.html" class="tp-link">Tooltips</a>
                            </li>
                            <li>
                                <a href="ui-typography.html" class="tp-link">Typography</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="widgets.html" class="tp-link">
                        <i data-feather="aperture"></i>
                        <span> Widgets </span>
                    </a>
                </li>

                <li>
                    <a href="#sidebarAdvancedUI" data-bs-toggle="collapse">
                        <i data-feather="cpu"></i>
                        <span> Extended UI </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAdvancedUI">
                        <ul class="nav-second-level">
                            <li>
                                <a href="extended-carousel.html" class="tp-link">Carousel</a>
                            </li>
                            <li>
                                <a href="extended-notifications.html" class="tp-link">Notifications</a>
                            </li>
                            <li>
                                <a href="extended-offcanvas.html" class="tp-link">Offcanvas</a>
                            </li>
                            <li>
                                <a href="extended-range-slider.html" class="tp-link">Range Slider</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#sidebarIcons" data-bs-toggle="collapse">
                        <i data-feather="award"></i>
                        <span> Icons </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarIcons">
                        <ul class="nav-second-level">
                            <li>
                                <a href="icons-feather.html" class="tp-link">Feather Icons</a>
                            </li>
                            <li>
                                <a href="icons-mdi.html" class="tp-link">Material Design Icons</a>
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
