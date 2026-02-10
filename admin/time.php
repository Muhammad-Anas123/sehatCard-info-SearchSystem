<?php
// (A) SET THE TIME TO RUN
$runAT = "2019-05-19 20:20:20"; // RUN THIS AT YYYY-MM-DD HH:MM:SS
$runAT = strtotime($runAT);
echo "Started";
 
// (B) LOOP UNTIL IT'S TIME
while (true) {
  if (strtotime("now") >= $runAT) {
    // (B1) DO YOUR STUFF HERE
    echo "Running!";
 
    // (B2) STOP LOOPING
    break;
  }
  sleep(10); // WAIT FOR X SECONDS
}