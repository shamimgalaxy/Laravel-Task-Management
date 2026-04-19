 <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                      
                        
                        <li> 
                            <a class="waves-effect waves-dark" href="{{ route('dashboard') }}" aria-expanded="false">
                                <i class="icon-speedometer"></i>
                                <span class="hide-menu">Dashboard </span></a>
                           
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="ti-layout-grid2"></i>
                            <span class="hide-menu">Category Module</span>
                        </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('category.add') }}">Add Category</a></li>
                                <li><a href="{{ route('category.manage') }}">Manage Category</a></li> 
                            </ul>
                        </li>
                        
                        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="ti-email"></i>
                            <span class="hide-menu">Task Module</span>
                        </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('task.add') }}">Add Task</a></li>
                                <li><a href="{{ route('task.manage') }}">Manage Task</a></li>
                                
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="ti-files"></i>
                            <span class="hide-menu">Submission Module</span>
                        </a>
                            <ul aria-expanded="false" class="collapse">
                                
                                <li><a href="{{ route('admin.all') }}">Manage Submission</a></li>  
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="ti-pie-chart"></i>
                            <span class="hide-menu">Coupon Module</span>
                        </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="chart-morris.html">Add Coupon</a></li>
                                <li><a href="chart-chartist.html">Manage Coupon</a></li>
                               
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="ti-light-bulb"></i>
                            <span class="hide-menu">Setting Module</span>
                        </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="icon-material.html">Company Setting</a></li>
                                <li><a href="icon-fontawesome.html">Tax Setting</a></li>
                                <li><a href="icon-fontawesome.html">Shipping Setting</a></li>
                                
                            </ul>
                        </li>
                        
                     
                       
                        <li> <a class="waves-effect waves-dark" href="http://eliteadmin.themedesigner.in/demos/bt4/documentation/documentation.html" aria-expanded="false"><i class="far fa-circle text-danger"></i><span class="hide-menu">Documentation</span></a></li>
                        <li> <a class="waves-effect waves-dark" href="pages-login.html" aria-expanded="false"><i class="far fa-circle text-success"></i><span class="hide-menu">Log Out</span></a></li>
                        <li> <a class="waves-effect waves-dark" href="pages-faq.html" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">FAQs</span></a></li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>