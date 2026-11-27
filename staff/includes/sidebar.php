<!--sidebar-menu-->
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i style="color:white" class="icon icon-home"></i> <span style="color:white">Dashboard</span></a> </li>
    <li  class="<?php if($page=='member'){ echo 'active'; }?>"><a href="members.php"><i style="color:white" class="icon icon-calendar"></i> <span style="color:white">View Gym Members</span></a></li>
    <li class="<?php if($page=='equipment'){ echo 'active'; }?>"><a href="equipment.php"><i style="color:white" class="icon icon-calendar"></i> <span style="color:white">View Gym Equipments</span></a></li>
    <li class="<?php if($page=='announcement'){ echo 'active'; }?>"><a href="announcement.php"><i style="color:white" class="icon icon-calendar"></i> <span style="color:white">View Gym Announcements</span> </a>
   
     <li class="<?php if($page=='membersts'){ echo 'active'; }?>"><a href="member-status.php"><i style="color:white" class="icon icon-eye-open"></i> <span style="color:white">Member's Status</span></a></li>
     <li class="<?php if($page=='task'){ echo 'active'; }?>"><a href="member-task.php"><i style="color:white" class="icon icon-eye-open"></i> <span style="color:white">View Members Task List</span></a></li>
    <li class="<?php if($page=='payment'){ echo 'active'; }?>"><a href="payment.php"><i style="color:white" class="icon icon-calendar"></i> <span style="color:white">Manage Member Payment</span></a></li>
    <li class="<?php if($page=='attendance'){ echo 'active'; }?>"><a href="attendance.php"><i style="color:white" class="icon icon-calendar"></i> <span style="color:white">Manage Member Attendance</span></a></li>

  </ul>
</div>
<!--sidebar-menu-->