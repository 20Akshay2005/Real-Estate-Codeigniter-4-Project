 <!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu">
    <!-- Logo Light -->
    <a href="<?php echo base_url() ?>public/admin/index" class="logo logo-light">
        <span class="logo-lg">
            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="logo" height="52">
        </span>
        <span class="logo-sm">
            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="small logo" height="22">
        </span>
    </a>
    <!-- Logo Dark -->
    <a href="<?php echo base_url() ?>public/admin/index" class="logo logo-dark">
        <span class="logo-lg">
            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="dark logo" height="52">
        </span>
        <span class="logo-sm">
            <img src="<?php echo base_url() ?>public/admin/assets/images/favicon.ico" alt="small logo" height="22">
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <button type="button" class="btn button-sm-hover p-0" data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
        <i class="ri-checkbox-blank-circle-line align-middle"></i>
    </button>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!--- Sidemenu -->
        <ul class="side-nav">
            <li class="side-nav-title side-nav-item">Navigation</li>
            <li class="side-nav-item">
                <a  href="<?php echo base_url() ?>admin/index" class="side-nav-link">
                    <i class="uil-home-alt"></i>
                    <span> Dashboards </span>
                </a>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#builder" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Builders</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="builder">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-builder/builder-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-builder/add-builder">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#location" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Location</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="location">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-location/location-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-location/create-location">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#type" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Property Type</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="type">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-prop-type/prop-type-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-prop-type/create-prop-type">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#prop_status" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Property Status</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="prop_status">
                    <ul class="side-nav-second-level">
                        <li>
                        <a href="<?php echo base_url() ?>admin/manage-prop-status/prop-status-list">List</a>
                        </li>
                        <li>
                        <a href="<?php echo base_url() ?>admin/manage-prop-status/add-prop-status">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#specification" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Property Specification</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="specification">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-prop-spec/prop-spec-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-prop-spec/add-prop-spec">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#property" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>property</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="property">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-property/property-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-property/add-property">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#blogs" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Blogs</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="blogs">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-blog/blog-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-blog/add-blog">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#testimonial" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                    <i class="ri-apps-line"></i>
                    <span>Testimonials</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="testimonial">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-testimonial/testimonial-list">List</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/manage-testimonial/add-testimonial">Add</a>
                        </li>
                    </ul>
                </div>
            </li>
            
            <li class="side-nav-item">
                <a class="side-nav-link" data-bs-toggle="offcanvas" href="#theme-settings-offcanvas">
                    <i class="ri-settings-3-line noti-icon"></i>
                    <span> Theme Setting </span>
                    <span class="menu-arrow"></span>
                </a>
            </li>
        </ul>
        <!--- End Sidemenu -->
        <div class="clearfix"></div>
    </div>
</div>
<!-- ========== Left Sidebar End ========== -->
