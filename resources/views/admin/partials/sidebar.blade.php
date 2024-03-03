<!--====== Start Left Sidebar Section======-->
<section id="left-sidebar-area">
    <!--   Left Sidebar  -->
    <div id="left-sidebar-section">
        <aside>
            <div class="left-sidebar" id="wrapper-sidebar">
                <ul>
                    <li>
                        <a href="{{ url('/dashboard') }}">
                            <i class="material-icons">home</i>{{ __('message.dashboard') }}</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminEmployers') || request()->routeIs('adminEditEmp') ? 'active' : '' }}"
                            href="{{ url(ROUTE_EMPLOYER) }}">
                            <i class="material-icons">supervisor_account</i>{{ __('message.employers') }}</a>
                    </li>
                    <li><a class="{{ request()->routeIs('adminCanTrash') || request()->routeIs('adminEditCan') || request()->routeIs('adminCandidates') ? 'active' : '' }}"
                            href="{{ url(ROUTE_CANDIDATE) }}"><i
                                class="material-icons">person</i>{{ __('message.candidate') }}</a></li>
                    <li><a class="{{ request()->routeIs('adminTestiEdit') || request()->routeIs('adminTestimonial') || request()->routeIs('adminTestimonials') ? 'active' : '' }}"
                            href="{{ route('adminTestimonials') }}"><i
                                class="material-icons">comment</i>{{ __('message.testimonial') }}</a></li>
                    <li>
                        <a class="{{ request()->routeIs('adminEditCat') || request()->routeIs('adminCategory') ? 'active' : '' }}"
                            href="{{ route('adminCategory') }}">
                            <i class="material-icons">format_align_center</i>{{ __('message.category') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('adminSubCategory') }}">
                            <i class="material-icons">format_align_center</i>{{ __('message.sub_category') }}
                        </a>
                    </li>
                    <li><a class="{{ request()->routeIs('adminPostCreate') || request()->routeIs('adminPosts') || request()->routeIs('adminPostEdit') || request()->routeIs('adminPostShow') || request()->routeIs('adminPostTrash') ? 'active' : '' }}"
                            href="{{ url(ROUTE_POST) }}"><i class="material-icons">collections</i>Posts</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminShow') || request()->routeIs('adminJobs') || request()->routeIs('adminShow') ? 'active' : '' }}"
                            href="{{ url('/dashboard/job') }}"><i
                                class="material-icons">business_center</i>{{ __('message.jobs') }}</a>
                    </li>

                    <li><a class="{{ request()->routeIs('dashboard.settings') ? 'active' : '' }}"
                            href="{{ route('dashboard.settings') }}"><i class="material-icons">settings</i>General
                            Settings</a></li>
                </ul>
            </div>
        </aside>
    </div>
    <!--   Left Sidebar  -->
</section>
<!--====== End Left Sidebar Section======-->
