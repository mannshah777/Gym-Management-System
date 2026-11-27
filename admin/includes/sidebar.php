<div id="sidebar"><a href="#" class="visible-phone"><i class="fas fa-home"></i> Dashboard</a>
  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i style="color:white"class="fas fa-tachometer-alt"></i> <span style="color:white">Dashboard</span></a> </li>
    <li class="<?php if($page=='members'){ echo 'active'; }?>"> <a href="allmembers.php"><i style="color:white"class="fas fa-users"></i> <span style="color:white">Manage Gym Members</span></a></li>
    <li class="<?php if($page=='equipment'){ echo 'active'; }?>"> <a href="equipment.php"><i style="color:white"class="fas fa-dumbbell"></i> <span style="color:white">Gym Equipment</span></a></li>
    <li class="<?php if($page=='plan'){ echo 'active'; }?>"> <a href="plan.php"><i style="color:white"class="fas fa-dumbbell"></i> <span style="color:white">Gym Membership Plans</span></a></li>
    <li class="<?php if($page=='attendance'){ echo 'active'; } ?>"> <a href="attendance.php"><i style="color:white"class="fas fa-calendar-alt"></i> <span style="color:white">Manage Member Attendance</span></a></li>

    
    <li class="<?php if($page=='manage-customer-progress'){ echo 'active'; }?>"><a href="customer-progress.php"><i style="color:white"class="fas fa-tasks"></i> <span style="color:white">Manage Member Progress</span></a></li>

    <li class="<?php if($page=='member-status'){ echo 'active'; }?>"><a href="member-status.php"><i style="color:white"class="fas fa-eye"></i> <span style="color:white">View Member's Status</span></a></li>

    <li class="<?php if($page=='payment'){ echo 'active'; }?>"><a href="payment.php"><i style="color:white" class="fas fa-hand-holding-usd"></i> <span style="color:white">Manage Member Payment</span></a></li>

    <li class="<?php if($page=='announcement'){ echo 'active'; }?>"><a href="list-announcement.php"><i style="color:white"class="fas fa-bullhorn"></i> <span style="color:white">Manage Gym Announcements</span></a></li>
    

    <li class="<?php if($page=='staff'){ echo 'active'; }?>"> <a href="staffs.php"><i style="color:white"class="fas fa-briefcase"></i> <span style="color:white">Manage Gym Staff</span></a></li>
    
    <li class="<?php if($page=='report'){ echo 'active'; }?>"> <a href="members-report.php"><i style="color:white"class="fas fa-file"></i> <span style="color:white">View Member Reports</span></a></li>
    

     
   
   
  </ul>
</div>