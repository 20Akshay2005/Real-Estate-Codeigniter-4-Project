 <!-- Theme Settings -->
 <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">
     <div class="d-flex align-items-center bg-primary p-3 offcanvas-header">
         <h5 class="text-white m-0">Theme Settings</h5>
         <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
     </div>

     <div class="offcanvas-body p-0">
         <div data-simplebar class="h-100">
             <div class="card mb-0 p-3">
                 <h5 class="mt-0 font-16 fw-bold mb-3">Choose Layout</h5>
                 <div class="row">
                     <div class="col-4">
                         <div class="form-check card-radio">
                             <input id="customizer-layout01" name="data-layout" type="radio" value="vertical" class="form-check-input">
                             <label class="form-check-label p-0 avatar-md w-100" for="customizer-layout01">
                                 <span class="d-flex h-100">
                                     <span class="flex-shrink-0">
                                         <span class="bg-light d-flex h-100 border-end flex-column p-1 px-2">
                                             <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                         </span>
                                     </span>
                                     <span class="flex-grow-1">
                                         <span class="d-flex h-100 flex-column">
                                             <span class="bg-light d-block p-1"></span>
                                         </span>
                                     </span>
                                 </span>
                             </label>
                         </div>
                         <h5 class="font-14 text-center text-muted mt-2">Vertical</h5>
                     </div>
                 </div>

                 <h5 class="my-3 font-16 fw-bold">Color Scheme</h5>

                 <div class="colorscheme-cardradio">
                     <div class="row">
                         <div class="col-4">
                             <div class="form-check card-radio">
                                 <input class="form-check-input" type="radio" name="data-theme" id="layout-color-light" value="light">
                                 <label class="form-check-label p-0 avatar-md w-100" for="layout-color-light">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column bg-white">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Light</h5>
                         </div>

                         <div class="col-4">
                             <div class="form-check card-radio">
                                 <input class="form-check-input" type="radio" name="data-theme" id="layout-color-dark" value="dark">
                                 <label class="form-check-label p-0 avatar-md w-100 bg-black" for="layout-color-dark">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light-lighten d-flex h-100 flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-light-lighten rounded mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light-lighten d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Dark</h5>
                         </div>
                     </div>
                 </div>

                 <div id="layout-width">
                     <h5 class="my-3 font-16 fw-bold">Layout Mode</h5>

                     <div class="row">
                         <div class="col-4">
                             <div class="form-check card-radio">
                                 <input class="form-check-input" type="radio" name="data-layout-mode" id="layout-mode-fluid" value="fluid">
                                 <label class="form-check-label p-0 avatar-md w-100" for="layout-mode-fluid">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Fluid</h5>
                         </div>
                         <div class="col-4" id="layout-boxed">
                             <div class="form-check card-radio">
                                 <input class="form-check-input" type="radio" name="data-layout-mode" id="layout-mode-boxed" value="boxed">
                                 <label class="form-check-label p-0 avatar-md w-100 px-2" for="layout-mode-boxed">
                                     <span class="d-flex h-100 border-start border-end">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end flex-column p-1">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Boxed</h5>
                         </div>

                         <div class="col-4" id="layout-detached">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-layout-mode" id="data-layout-detached" value="detached">
                                 <label class="form-check-label p-0 avatar-md w-100" for="data-layout-detached">
                                     <span class="d-flex h-100 flex-column">
                                         <span class="bg-light d-flex p-1 align-items-center border-bottom">
                                             <span class="d-block p-1 bg-dark-lighten rounded me-1"></span>
                                             <span class="d-block border border-3 ms-auto"></span>
                                             <span class="d-block border border-3 ms-1"></span>
                                             <span class="d-block border border-3 ms-1"></span>
                                             <span class="d-block border border-3 ms-1"></span>
                                         </span>
                                         <span class="d-flex h-100 p-1 px-2">
                                             <span class="flex-shrink-0">
                                                 <span class="bg-light d-flex h-100 flex-column p-1 px-2">
                                                     <span class="d-block border border-3 w-100 mb-1"></span>
                                                     <span class="d-block border border-3 w-100 mb-1"></span>
                                                     <span class="d-block border border-3 w-100"></span>
                                                 </span>
                                             </span>
                                         </span>
                                         <span class="bg-light d-block p-1 mt-auto px-2"></span>
                                     </span>

                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Detached</h5>
                         </div>
                     </div>
                 </div>

                 <h5 class="my-3 font-16 fw-bold">Topbar Color</h5>

                 <div class="row">
                     <div class="col-4">
                         <div class="form-check card-radio">
                             <input class="form-check-input" type="radio" name="data-topbar-color" id="topbar-color-light" value="light">
                             <label class="form-check-label p-0 avatar-md w-100" for="topbar-color-light">
                                 <span class="d-flex h-100">
                                     <span class="flex-shrink-0">
                                         <span class="bg-light d-flex h-100 border-end  flex-column p-1 px-2">
                                             <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                         </span>
                                     </span>
                                     <span class="flex-grow-1">
                                         <span class="d-flex h-100 flex-column">
                                             <span class="bg-light d-block p-1"></span>
                                         </span>
                                     </span>
                                 </span>
                             </label>
                         </div>
                         <h5 class="font-14 text-center text-muted mt-2">Light</h5>
                     </div>
                     <div class="col-4">
                         <div class="form-check card-radio">
                             <input class="form-check-input" type="radio" name="data-topbar-color" id="topbar-color-dark" value="dark">
                             <label class="form-check-label p-0 avatar-md w-100" for="topbar-color-dark">
                                 <span class="d-flex h-100">
                                     <span class="flex-shrink-0">
                                         <span class="bg-light d-flex h-100 border-end  flex-column p-1 px-2">
                                             <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                             <span class="d-block border border-3 w-100 mb-1"></span>
                                         </span>
                                     </span>
                                     <span class="flex-grow-1">
                                         <span class="d-flex h-100 flex-column">
                                             <span class="bg-dark d-block p-1"></span>
                                         </span>
                                     </span>
                                 </span>
                             </label>
                         </div>
                         <h5 class="font-14 text-center text-muted mt-2">Dark</h5>
                     </div>
                 </div>

                 <div id="sidebar-color">
                     <h5 class="my-3 font-16 fw-bold">Sidebar Color</h5>

                     <div class="row">
                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-color" id="leftbar-color-light" value="light">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-color-light">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Light</h5>
                         </div>
                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-color" id="leftbar-color-dark" value="dark">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-color-dark">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-dark d-flex h-100 flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-light-lighten rounded mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Dark</h5>
                         </div>
                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-color" id="leftbar-color-default" value="default">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-color-default">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-primary bg-gradient d-flex h-100 flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-light-lighten rounded mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                                 <span class="d-block border opacity-25 border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Brand</h5>
                         </div>
                     </div>
                 </div>

                 <div id="sidebar-size">
                     <h5 class="my-3 font-16 fw-bold">Sidebar Size</h5>

                     <div class="row">
                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-size" id="leftbar-size-default" value="default">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-size-default">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column p-1 px-2">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Default</h5>
                         </div>

                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-size" id="leftbar-size-compact" value="compact">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-size-compact">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column p-1">
                                                 <span class="d-block p-1 bg-dark-lighten rounded mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Compact</h5>
                         </div>

                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-size" id="leftbar-size-small" value="condensed">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-size-small">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column">
                                                 <span class="d-block p-1 bg-dark-lighten mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Condensed</h5>
                         </div>

                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-size" id="leftbar-size-small-hover" value="sm-hover">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-size-small-hover">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="bg-light d-flex h-100 border-end  flex-column">
                                                 <span class="d-block p-1 bg-dark-lighten mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                                 <span class="d-block border border-3 w-100 mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Hover View</h5>
                         </div>

                         <div class="col-4">
                             <div class="form-check sidebar-setting card-radio">
                                 <input class="form-check-input" type="radio" name="data-sidenav-size" id="leftbar-size-full" value="full">
                                 <label class="form-check-label p-0 avatar-md w-100" for="leftbar-size-full">
                                     <span class="d-flex h-100">
                                         <span class="flex-shrink-0">
                                             <span class="d-flex h-100 border-end  flex-column">
                                                 <span class="d-block p-1 bg-dark-lighten mb-1"></span>
                                             </span>
                                         </span>
                                         <span class="flex-grow-1">
                                             <span class="d-flex h-100 flex-column">
                                                 <span class="bg-light d-block p-1"></span>
                                             </span>
                                         </span>
                                     </span>
                                 </label>
                             </div>
                             <h5 class="font-14 text-center text-muted mt-2">Full Layout</h5>
                         </div>
                     </div>
                 </div>

                 <div id="layout-position">
                     <h5 class="my-3 font-16 fw-bold">Layout Position</h5>

                     <div class="btn-group radio" role="group">
                         <input type="radio" class="btn-check" name="data-layout-position" id="layout-position-fixed" value="fixed">
                         <label class="btn btn-light w-sm" for="layout-position-fixed">Fixed</label>

                         <input type="radio" class="btn-check" name="data-layout-position" id="layout-position-scrollable" value="scrollable">
                         <label class="btn btn-light w-sm ms-0" for="layout-position-scrollable">Scrollable</label>
                     </div>
                 </div>

                 <div id="sidebar-user">
                     <div class="d-flex justify-content-between align-items-center mt-3">
                         <label class="font-16 fw-bold m-0" for="sidebaruser-check">Sidebar User Info</label>
                         <div class="form-check form-switch">
                             <input type="checkbox" class="form-check-input" name="sidebar-user" id="sidebaruser-check">
                         </div>
                     </div>
                 </div>

             </div>
         </div>

     </div>
     <div class="offcanvas-footer border-top p-3 text-center">
         <div class="row">
             <div class="col-6">
                 <button type="button" class="btn btn-light w-100" id="reset-layout">Reset</button>
             </div>
             <div class="col-6">
                 <button type="button" class="btn btn-primary w-100">Buy Now</button>
             </div>
         </div>
     </div>
 </div>
 
 <!-- Vendor js -->
 <script src="<?php echo base_url() ?>public/admin/assets/js/vendor.min.js"></script>

 <!-- Daterangepicker js -->
 <script src="<?php echo base_url() ?>public/admin/assets/vendor/daterangepicker/moment.min.js"></script>
 <script src="<?php echo base_url() ?>public/admin/assets/vendor/daterangepicker/daterangepicker.js"></script>


 <!-- Vector Map js -->
 <script src="<?php echo base_url() ?>public/admin/assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
 <script src="<?php echo base_url() ?>public/admin/assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

 <!-- Dashboard App js -->
 <script src="<?php echo base_url() ?>public/admin/assets/js/pages/demo.dashboard.js"></script>


 <!-- Datatable js -->
 <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>


 <!-- Product Demo App js -->
 <script src="<?php echo base_url() ?>public/admin/assets/js/pages/demo.products.js"></script>

 <!-- tinymce Editor -->
 <script src="<?php echo base_url() ?>public/admin/assets/js/tinymce/tinymce.min.js"></script>

<!-- Jquery CDN -->
 <script src="https://code.jquery.com/jquery-3.6.0.js"></script>

 <!-- App js -->
 <script src="<?php echo base_url() ?>public/admin/assets/js/app.js"></script>
 <script src="<?php echo base_url() ?>public/admin/assets/js/script.js"></script>
 
<!--  Select2 Js -->
<script src="<?php echo base_url() ?>public/admin/assets/vendor/select2/js/select2.min.js"></script>


<script src="https://cdn.ckeditor.com/4.10.0/standard/ckeditor.js"></script>

<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
    });
</script>

 <script>
     tinymce.init({
         selector: '#mytextarea',
         plugins: [
             'a11ychecker', 'advlist', 'advcode', 'advtable', 'autolink', 'checklist', 'export',
             'lists', 'link', 'image', 'charmap', 'code', 'preview', 'anchor', 'searchreplace', 'visualblocks',
             'powerpaste', 'fullscreen', 'formatpainter', 'insertdatetime', 'media', 'table', 'help', 'wordcount'
         ],
         toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright          alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
         height: 420,
         toolbar_sticky: true,
         autosave_ask_before_unload: true,
         autosave_interval: "30s",
         autosave_prefix: "{path}{query}-{id}-",
         autosave_restore_when_empty: false,
         autosave_retention: "2m",
         image_advtab: true,
         image_caption: true,
         quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
         noneditable_noneditable_class: "mceNonEditable",
         toolbar_mode: 'sliding',
         contextmenu: "link image imagetools table",
         /* enable title field in the Image dialog*/
         image_title: true,
         /* enable automatic uploads of images represented by blob or data URIs*/
         automatic_uploads: true,
         file_picker_types: 'image',
         file_picker_callback: function(callback, value, meta) {

             var input = document.createElement('input');
             input.setAttribute('type', 'file');
             input.setAttribute('accept', 'image/*');

             input.onchange = function() {
                 var file = this.files[0];

                 var reader = new FileReader();
                 reader.onload = function() {
                     var id = 'blobid' + (new Date()).getTime();
                     var blobCache = tinymce.activeEditor.editorUpload.blobCache;
                     var base64 = reader.result.split(',')[1];
                     var blobInfo = blobCache.create(id, file, base64);
                     blobCache.add(blobInfo);

                     callback(blobInfo.blobUri(), {
                         title: file.name
                     });
                 };
                 reader.readAsDataURL(file);
             };

             input.click();
         },
     });
 </script>
 <script>
     $("#title").keyup(function() {
         var Text = $(this).val();
         Text = Text.toLowerCase();
         Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');
         $("#slug").val(Text);
     });
 </script>
<script>
    let table = new DataTable('#products-datatable', {
    // options
    });
</script>
 </body>
 </html>
