<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i style="color:white" class="icon icon-home"></i> <span style="color:white">Dashboard</span></a> </li>
    <li class="<?php if($page=='todo'){ echo 'active'; }?>"> <a href="to-do.php"><i style="color:white" class="icon icon-pencil"></i> <span style="color:white">Add Task</span></a>

    </li>

    <li class="<?php if($page=='reminder'){ echo 'active'; }?>"><a href="customer-reminder.php"><i style="color:white" class="icon icon-time"></i> <span style="color:white">Reminders</span><span class="label label-important"><?php include 'reminder-count.php';?></span></a></li>
    <li class="<?php if($page=='payment'){ echo 'active'; }?>"> <a href="make-payment.php"><i style="color:white" class="icon icon-pencil"></i> <span style="color:white">Make Payment</span></a>
    <li class="<?php if($page=='announcement'){ echo 'active'; }?>"><a href="announcement.php"><i style="color:white" class="icon icon-bullhorn"></i> <span style="color:white">Announcement</span></a></li>
    <li class="<?php if($page=='attendance'){ echo 'active'; }?>"><a href="view-attendance-report.php"><i style="color:white" class="icon icon-bullhorn"></i> <span style="color:white">View Attendance</span></a></li>
    <li class="<?php if($page=='report'){ echo 'active'; }?>"><a href="my-report.php"><i style="color:white" class="icon icon-file"></i> <span style="color:white">My Report</span></a></li>
  </ul>
</div>