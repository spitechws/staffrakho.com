<section id="left-sidebar-area">
    <div id="left-sidebar-section">
        <aside>
            <div class="left-sidebar" id="wrapper-sidebar">
                <ul>
                    <li>
                        <a href="{{ route('dashboard') }}"><i class="material-icons">home</i>Dashboard</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminEmployers') || request()->routeIs('adminEditEmp') ? 'active' : '' }}"
                            href="{{ url(ROUTE_EMPLOYER) }}">
                            <i class="material-icons">supervisor_account</i>Employers</a>
                    </li>
                    <li><a class="{{ request()->routeIs('adminCanTrash') || request()->routeIs('adminEditCan') || request()->routeIs('adminCandidates') ? 'active' : '' }}"
                            href="{{ url(ROUTE_CANDIDATE) }}"><i class="material-icons">person</i>Job Seekers</a></li>
                    <li>
                        <a class="{{ request()->routeIs('adminTestiEdit') || request()->routeIs('adminTestimonial') || request()->routeIs('adminTestimonials') ? 'active' : '' }}"
                            href="{{ route('adminTestimonials') }}"><i
                                class="material-icons">comment</i>Testimonials</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminCMS') ? 'active' : '' }}"
                            href="{{ route('adminCMS') }}">
                            <i class="material-icons">comment</i>CMS Page
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminCategoryCreate') || request()->routeIs('adminCategory') ? 'active' : '' }}"
                            href="{{ route('adminCategory') }} ">
                            <i class="material-icons">format_align_center</i>Job Category
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminSubCategory') ? 'active' : '' }}"
                            href="{{ route('adminSubCategory') }}">
                            <i class="material-icons">format_align_center</i>Sub Category
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminMessage') ? 'active' : '' }}"
                            href="{{ route('adminMessage') }}">
                            <i class="material-icons">comment</i>Send Message
                        </a>
                    </li>
                    <li><a class="{{ request()->routeIs('adminPostCreate') || request()->routeIs('adminPosts') || request()->routeIs('adminPostEdit') || request()->routeIs('adminPostShow') || request()->routeIs('adminPostTrash') ? 'active' : '' }}"
                            href="{{ url(ROUTE_POST) }}"><i class="material-icons">collections</i>Posts</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('adminShow') || request()->routeIs('adminJobs') || request()->routeIs('adminShow') ? 'active' : '' }}"
                            href="{{ url('/dashboard/job') }}"><i class="material-icons">business_center</i>Jobs</a>
                    </li>

                    <li><a class="{{ request()->routeIs('dashboard.settings') ? 'active' : '' }}"
                            href="{{ route('dashboard.settings') }}"><i class="material-icons">settings</i>General
                            Settings</a></li>
                    <li><a class="{{ request()->routeIs('adminActivityLogs') || request()->routeIs('adminActivityLogShow') ? 'active' : '' }}"
                            href="{{ route('adminActivityLogs') }}"><i class="material-icons">history</i>Activity Logs</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
