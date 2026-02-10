<!-- Start wrapper-->
 <div id="wrapper">
 
  <!--Start sidebar-wrapper-->
   <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
     <div class="brand-logo">
      <a href="{{route('admin.dashboard')}}">
       <img src="{{asset('admin/assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
       <h5 class="logo-text">Dashtreme Admin</h5>
     </a>
   </div>
   <ul class="sidebar-menu do-nicescrol">
      <li class="sidebar-header">MAIN NAVIGATION</li>
      <li>
        <a href="{{route('admin.dashboard')}}">
          <i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span>
        </a>
      </li>


      <li>
        <a href="{{route('admin.fees.index')}}">
          <i class="zmdi zmdi-grid"></i> <span>Fees</span>
        </a>
      </li>

      <li>
        <a href="{{route('admin.leaves.index')}}">
          <i class="zmdi zmdi-face"></i> <span>Leave</span>
        </a>
      </li>

      <li>
        <a href="{{route('admin.categories.index')}}">
          <i class="zmdi zmdi-face"></i> <span>Category</span>
        </a>
      </li>

      <li>
        <a href="{{route('admin.rooms.index')}}">
          <i class="zmdi zmdi-face"></i> <span>Rooms</span>
        </a>
      </li>

      {{-- <li>
        <a href="{{route('admin.staff.index')}}">
          <i class="zmdi zmdi-face"></i> <span>Staff</span>
        </a>
      </li> --}}

       <li>
        <a href="{{route('admin.students.index')}}">
          <i class="zmdi zmdi-face"></i> <span>Student</span>
        </a>
      </li>


    </ul>
   
   </div>
   <!--End sidebar-wrapper-->